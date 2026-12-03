<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\MailStoreRequest;
use App\Http\Resources\MailResource;
use App\Http\Traits\ApiResponseTrait;
use App\Models\Mail;
use Illuminate\Support\Facades\Mail as MailFacade;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MailController extends Controller
{
    use ApiResponseTrait;

    /**
     * Get inbox mails (received mails).
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $perPage = (int) $request->input('per_page', 10);
        $mails = Mail::where('receiver_email', $user->email)
            ->where('is_draft', false)
            ->latest()
            ->paginate($perPage);

        return $this->successResponse(MailResource::collection($mails)->response()->getData(true), 'Inbox retrieved successfully.');
    }

    /**
     * Fetch emails from Gmail via IMAP
     */
    public function syncGmail(?Request $request = null): JsonResponse
    {
        $request = $request ?? request();
        try {
            // 1. Resolve IMAP server host and credentials from database
            $imapAccount = $this->resolveImapAccount();
            $imapHost = $imapAccount['host'] ?? 'imap.gmail.com';
            $imapPort = (int) ($imapAccount['port'] ?? 993);
            $imapEncryption = $imapAccount['encryption'] ?? 'ssl';
            $imapUsername = $imapAccount['username'] ?? 'mdi2025018@gmail.com';
            $imapPassword = $imapAccount['password'] ?? '';

            /** @var \Webklex\PHPIMAP\Client $client */
            $client = null;
            if (!empty($imapUsername) && !empty($imapPassword)) {
                try {
                    $cm = new \Webklex\PHPIMAP\ClientManager();
                    $client = $cm->make([
                        'host'          => $imapHost,
                        'port'          => $imapPort,
                        'protocol'      => 'imap',
                        'encryption'    => $imapEncryption,
                        'validate_cert' => true,
                        'username'      => $imapUsername,
                        'password'      => $imapPassword,
                        'authentication' => null,
                    ]);
                    $client->connect();
                } catch (\Throwable $cmEx) {
                    \Illuminate\Support\Facades\Log::warning('Dynamic IMAP client connect warning: ' . $cmEx->getMessage());
                }
            }

            if (!$client) {
                $client = \Webklex\IMAP\Facades\Client::account('default');
                $client->connect();
            }

            $highestUid = \App\Models\Mail::max('imap_uid') ?? 0;
            
            error_log("--- IMAP SYNC TRIGGERED ---");
            error_log("Highest UID in database: " . $highestUid);
            
            $inbox = $client->getFolder('INBOX');
            if (empty($inbox->path)) {
                $inbox->path = 'INBOX';
            }

            // Fetch the latest emails from Gmail INBOX in descending order
            $messages = collect();
            try {
                $messages = $inbox->query()->all()->setFetchOrderDesc()->limit(30)->get();
            } catch (\Throwable $imErr) {
                \Illuminate\Support\Facades\Log::warning('IMAP query notice: ' . $imErr->getMessage());
                try {
                    $messages = $inbox->messages()->all()->limit(30)->get();
                } catch (\Throwable $fbErr) {
                    \Illuminate\Support\Facades\Log::warning('IMAP fallback query notice: ' . $fbErr->getMessage());
                    $messages = collect();
                }
            }
            error_log("Found " . $messages->count() . " emails from Gmail query!");

            // Socket Fallback if library query returned 0 messages
            if ($messages->isEmpty()) {
                try {
                    $user = $imapUsername;
                    $pass = $imapPassword;
                    if ($user && $pass) {
                        $socketPrefix = ($imapEncryption === 'ssl') ? 'ssl://' : '';
                        $fp = @fsockopen($socketPrefix . $imapHost, $imapPort, $errno, $errstr, 5);
                        if ($fp) {
                            stream_set_timeout($fp, 5);
                            fgets($fp);
                            fputs($fp, "a001 LOGIN {$user} \"{$pass}\"\r\n");
                            while ($line = fgets($fp)) { if (str_contains($line, 'a001 OK') || str_contains($line, 'a001 NO')) break; }
                            fputs($fp, "a002 SELECT INBOX\r\n");
                            $totalMsgs = 0;
                            while ($line = fgets($fp)) {
                                if (preg_match('/\* (\d+) EXISTS/', $line, $m)) $totalMsgs = (int)$m[1];
                                if (str_contains($line, 'a002 OK')) break;
                            }
                            if ($totalMsgs > 0) {
                                $start = max(1, $totalMsgs - 25);
                                fputs($fp, "a003 FETCH {$start}:{$totalMsgs} (UID ENVELOPE BODY.PEEK[TEXT])\r\n");
                                $currentUid = null;
                                $currentSubj = '';
                                $currentSenderMail = '';
                                $currentSenderName = '';
                                $currentDateStr = null;
                                while ($line = fgets($fp)) {
                                    if (preg_match('/\* \d+ FETCH \(UID (\d+)/i', $line, $m)) {
                                        $currentUid = (int)$m[1];
                                    }
                                    if (preg_match('/ENVELOPE \(\"([^\"]*)\" \"([^\"]*)\"/i', $line, $m)) {
                                        $currentDateStr = $m[1] ?: null;
                                        $currentSubj = mb_decode_mimeheader($m[2]);
                                    }
                                    if (preg_match('/\(\(\"([^\"]*)\" NIL \"([^\"]*)\" \"([^\"]*)\"\)\)/i', $line, $m)) {
                                        $currentSenderName = mb_decode_mimeheader($m[1]);
                                        $currentSenderMail = $m[2] . '@' . $m[3];
                                    }
                                    if ($currentUid) {
                                        $cleanSubj = trim(preg_replace('/^(\s*Re:\s*|\s*Fwd:\s*)+/i', '', $currentSubj));
                                        $existingMail = null;
                                        if (!empty($cleanSubj)) {
                                            $existingMail = \App\Models\Mail::where(function($q) use ($cleanSubj) {
                                                $q->where('subject', $cleanSubj)
                                                  ->orWhere('subject', 'LIKE', 'Re: ' . $cleanSubj)
                                                  ->orWhere('subject', 'LIKE', 'Re:%' . $cleanSubj)
                                                  ->orWhere('subject', 'LIKE', 'Fwd: ' . $cleanSubj);
                                            })->first();
                                        }

                                        $parentId = $existingMail ? $existingMail->id : null;
                                        $threadId = $existingMail ? ($existingMail->thread_id ?: $existingMail->id) : null;

                                        $parsedRecvAt = now();
                                        if ($currentDateStr) {
                                            try {
                                                $parsedRecvAt = \Carbon\Carbon::parse($currentDateStr);
                                            } catch (\Throwable $e) {}
                                        }

                                        $receiverEmail = $user ?: $imapUsername;
                                        $mailItem = \App\Models\Mail::firstOrCreate([
                                            'imap_uid' => $currentUid,
                                        ], [
                                            'sender_email' => $currentSenderMail ?: 'external@gmail.com',
                                            'sender_name' => $currentSenderName ?: ($currentSenderMail ?: 'Sender'),
                                            'receiver_email' => $receiverEmail,
                                            'receiver_name' => 'User',
                                            'subject' => $currentSubj ?: '(No Subject)',
                                            'body' => '<p>' . htmlspecialchars($currentSubj ?: 'Email content') . '</p>',
                                            'parent_id' => $parentId,
                                            'thread_id' => $threadId,
                                            'received_at' => $parsedRecvAt,
                                            'is_read' => true,
                                            'is_starred' => false,
                                            'is_draft' => false,
                                        ]);
                                        if (!$mailItem->thread_id) {
                                            $mailItem->update(['thread_id' => $mailItem->id]);
                                        }
                                        $currentUid = null;
                                    }
                                    if (str_contains($line, 'a003 OK')) break;
                                }
                            }
                            fclose($fp);
                        }
                    }
                } catch (\Throwable $sockErr) {
                    \Illuminate\Support\Facades\Log::warning('Direct socket IMAP notice: ' . $sockErr->getMessage());
                }
            }
            
            foreach($messages as $message) {
                $uid = (int) $message->getUid();
                if (!$uid) continue;
                error_log("Processing email with UID: " . $uid);

                $subjectRaw = $message->getSubject();
                $subjectStr = is_array($subjectRaw) ? ($subjectRaw[0] ?? '(No Subject)') : (string) $subjectRaw;
                $subject = mb_decode_mimeheader($subjectStr ?: '(No Subject)');
                
                try {
                    $body = $message->getHTMLBody() ?? $message->getTextBody() ?? '';
                } catch (\Throwable $e) {
                    $body = '<p>(Email body preview unavailable)</p>';
                }
                if (empty($body)) {
                    try {
                        $body = $message->getTextBody() ?: '<p>(No body content)</p>';
                    } catch (\Throwable $e) {
                        $body = '<p>(No body content)</p>';
                    }
                }
                
                $dateObj = $message->getDate();
                $dateVal = is_array($dateObj) ? ($dateObj[0] ?? now()) : ($dateObj ?? now());
                try {
                    $receivedAt = \Carbon\Carbon::parse($dateVal);
                } catch (\Throwable $dErr) {
                    $receivedAt = now();
                }
                
                $user = auth()->user();
                $receiverEmail = $user ? $user->email : $imapUsername;
                $receiverName = $user ? $user->name : 'User';

                // Try to get recipient from message header if available
                $toObj = $message->getTo();
                if ($toObj) {
                    $firstTo = is_array($toObj) ? ($toObj[0] ?? null) : ($toObj->first() ?? null);
                    if ($firstTo && !empty($firstTo->mail)) {
                        $receiverEmail = mb_decode_mimeheader((string) $firstTo->mail);
                        if (!empty($firstTo->personal)) {
                            $receiverName = mb_decode_mimeheader((string) $firstTo->personal);
                        }
                    }
                }
                
                $fromObj = $message->getFrom();
                $firstFrom = is_array($fromObj) ? ($fromObj[0] ?? null) : ($fromObj->first() ?? null);
                $senderEmail = $firstFrom ? mb_decode_mimeheader((string) ($firstFrom->mail ?? 'unknown@example.com')) : 'unknown@example.com';
                $senderName = $firstFrom ? mb_decode_mimeheader((string) ($firstFrom->personal ?? '')) : '';
                
                if (empty($senderName)) {
                    $senderUser = $this->findUserByEmail($senderEmail);
                    if ($senderUser) {
                        $senderName = $senderUser->name;
                    } else {
                        $senderName = ucfirst(explode('@', $senderEmail)[0] ?? $senderEmail);
                    }
                }

                $cleanSubj = trim(preg_replace('/^(\s*Re:\s*|\s*Fwd:\s*)+/i', '', $subject));
                $existingMail = null;
                if (!empty($cleanSubj)) {
                    $existingMail = \App\Models\Mail::where(function($q) use ($cleanSubj) {
                            $q->where('subject', $cleanSubj)
                              ->orWhere('subject', 'LIKE', 'Re: ' . $cleanSubj)
                              ->orWhere('subject', 'LIKE', 'Re:%' . $cleanSubj)
                              ->orWhere('subject', 'LIKE', 'Fwd: ' . $cleanSubj);
                        })->first();
                }

                $parentId = $existingMail ? $existingMail->id : null;
                $threadId = $existingMail ? ($existingMail->thread_id ?: $existingMail->id) : null;

                // Handle attachments
                $attachmentData = [];
                try {
                    if ($message->hasAttachments()) {
                        $attachments = $message->getAttachments();
                        foreach ($attachments as $att) {
                            $attName = $att->getName() ?: 'attachment';
                            $attExt = $att->getExtension() ?: pathinfo($attName, PATHINFO_EXTENSION);
                            $uniqueFilename = 'imap_' . $uid . '_' . uniqid() . ($attExt ? '.' . $attExt : '');
                            $storageDir = storage_path('app/public/attachments');
                            if (!is_dir($storageDir)) {
                                @mkdir($storageDir, 0755, true);
                            }
                            $saved = @$att->save($storageDir, $uniqueFilename);
                            if ($saved) {
                                $attachmentData[] = [
                                    'name' => $attName,
                                    'path' => 'attachments/' . $uniqueFilename,
                                    'size' => $att->getSize() ?: 0,
                                    'mime' => $att->getMimeType() ?: 'application/octet-stream',
                                    'url' => asset('storage/attachments/' . $uniqueFilename),
                                ];
                            }
                        }
                    }
                } catch (\Throwable $attErr) {
                    \Illuminate\Support\Facades\Log::warning('Attachment download warning: ' . $attErr->getMessage());
                }

                $syncedMail = \App\Models\Mail::firstOrCreate([
                    'imap_uid' => $uid,
                ], [
                    'sender_email' => $senderEmail,
                    'sender_name' => $senderName,
                    'receiver_email' => $receiverEmail,
                    'receiver_name' => $receiverName,
                    'subject' => $subject,
                    'body' => $body,
                    'attachments' => !empty($attachmentData) ? $attachmentData : null,
                    'parent_id' => $parentId,
                    'thread_id' => $threadId,
                    'received_at' => $receivedAt,
                    'is_read' => $message->hasFlag('SEEN'),
                    'is_starred' => $message->hasFlag('FLAGGED'),
                    'is_draft' => false,
                ]);

                if (!$syncedMail->thread_id) {
                    $syncedMail->update(['thread_id' => $syncedMail->id]);
                }
            }
            
            return $this->getAllMails($request);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('IMAP Error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Fetch all emails from database
     */
    public function getAllMails(?Request $request = null): JsonResponse
    {
        $request = $request ?? request();
        try {
            $user = auth()->user();
            $mails = \App\Models\Mail::withTrashed()->orderBy('received_at', 'desc')->orderBy('created_at', 'desc')->get();
            
            $mapped = [];
            foreach($mails as $mail) {
                $folder = 'inbox';
                if ($mail->trashed()) {
                    $folder = 'trash';
                } elseif ($mail->is_draft) {
                    $folder = 'drafts';
                } elseif ($user && $mail->sender_email === $user->email) {
                    $folder = 'sent';
                }

                $senderName = $mail->sender_name;
                if (empty($senderName)) {
                    $senderUser = $this->findUserByEmail($mail->sender_email);
                    $senderName = $senderUser ? $senderUser->name : ucfirst(explode('@', $mail->sender_email)[0] ?? $mail->sender_email);
                    $mail->update(['sender_name' => $senderName]);
                }

                $receiverName = $mail->receiver_name;
                if (empty($receiverName)) {
                    $receiverUser = $this->findUserByEmail($mail->receiver_email);
                    $receiverName = $receiverUser ? $receiverUser->name : ucfirst(explode('@', $mail->receiver_email)[0] ?? $mail->receiver_email);
                    $mail->update(['receiver_name' => $receiverName]);
                }

                $mailDate = $mail->received_at ?? $mail->created_at;

                $attachments = $mail->attachments ?? [];
                $formattedAttachments = [];
                if (!empty($attachments) && is_array($attachments)) {
                    foreach ($attachments as $att) {
                        $formattedAttachments[] = [
                            'name' => $att['name'] ?? 'attachment',
                            'url' => $att['url'] ?? asset('storage/' . ($att['path'] ?? '')),
                            'size' => $att['size'] ?? 0,
                            'mime' => $att['mime'] ?? 'application/octet-stream',
                        ];
                    }
                }

                $displayTime = $mailDate->isToday() 
                    ? $mailDate->format('h:i A') 
                    : ($mailDate->isCurrentYear() ? $mailDate->format('M d, h:i A') : $mailDate->format('M d, Y, h:i A'));

                $mapped[] = [
                    'id' => $mail->id,
                    'parent_id' => $mail->parent_id,
                    'thread_id' => $mail->thread_id ?: $mail->id,
                    'sender' => $senderName,
                    'sender_name' => $senderName,
                    'sender_email' => $mail->sender_email,
                    'receiver' => $receiverName,
                    'receiver_name' => $receiverName,
                    'receiver_email' => $mail->receiver_email,
                    'subject' => $mail->subject,
                    'preview' => \Illuminate\Support\Str::limit(strip_tags($mail->body), 100),
                    'body' => $mail->body,
                    'time' => $displayTime,
                    'fullDate' => $mailDate->format('M d, Y \a\t h:i A'),
                    'timestamp' => $mailDate->timestamp * 1000,
                    'isRead' => (bool)$mail->is_read,
                    'isFavorite' => (bool)$mail->is_starred,
                    'hasAttachments' => !empty($formattedAttachments),
                    'attachments' => $formattedAttachments,
                    'folder' => $folder,
                    'parent_mail' => $mail->parent ? [
                        'id' => $mail->parent->id,
                        'sender_name' => $mail->parent->sender_name ?: $mail->parent->sender_email,
                        'sender_email' => $mail->parent->sender_email,
                        'subject' => $mail->parent->subject,
                        'preview' => \Illuminate\Support\Str::limit(strip_tags($mail->parent->body), 100),
                        'fullDate' => ($mail->parent->received_at ?? $mail->parent->created_at)?->format('M d, Y \a\t h:i A'),
                    ] : null,
                    'tags' => []
                ];
            }
            
            $perPage = (int) ($request ? $request->input('per_page', 0) : 0);
            if ($perPage > 0) {
                $page = (int) ($request ? $request->input('page', 1) : 1);
                $total = count($mapped);
                $offset = ($page - 1) * $perPage;
                $paginatedData = array_slice($mapped, $offset, $perPage);

                return response()->json([
                    'success' => true,
                    'data' => $paginatedData,
                    'pagination' => [
                        'total' => $total,
                        'per_page' => $perPage,
                        'current_page' => $page,
                        'last_page' => max(1, (int) ceil($total / $perPage)),
                    ]
                ]);
            }

            return response()->json(['success' => true, 'data' => $mapped]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Fetch DB Error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }


    /**
     * Get sent mails.
     */
    public function sent(Request $request): JsonResponse
    {
        $user = $request->user();
        $perPage = (int) $request->input('per_page', 10);
        $mails = Mail::where('sender_email', $user->email)
            ->where('is_draft', false)
            ->latest()
            ->paginate($perPage);

        return $this->successResponse(MailResource::collection($mails)->response()->getData(true), 'Sent messages retrieved successfully.');
    }

    /**
     * Get draft mails.
     */
    public function drafts(Request $request): JsonResponse
    {
        $user = $request->user();
        $perPage = (int) $request->input('per_page', 10);
        $mails = Mail::where('sender_email', $user->email)
            ->where('is_draft', true)
            ->latest()
            ->paginate($perPage);

        return $this->successResponse(MailResource::collection($mails)->response()->getData(true), 'Drafts retrieved successfully.');
    }

    /**
     * Get starred mails.
     */
    public function starred(Request $request): JsonResponse
    {
        $user = $request->user();
        $perPage = (int) $request->input('per_page', 10);
        $mails = Mail::where('is_starred', true)
            ->where(function ($query) use ($user) {
                $query->where('sender_email', $user->email)
                      ->orWhere('receiver_email', $user->email);
            })
            ->latest()
            ->paginate($perPage);

        return $this->successResponse(MailResource::collection($mails)->response()->getData(true), 'Starred messages retrieved successfully.');
    }

    /**
     * Get trash (soft deleted) mails.
     */
    public function trash(Request $request): JsonResponse
    {
        $user = $request->user();
        $perPage = (int) $request->input('per_page', 10);
        $mails = Mail::onlyTrashed()
            ->where(function ($query) use ($user) {
                $query->where('sender_email', $user->email)
                      ->orWhere('receiver_email', $user->email);
            })
            ->latest()
            ->paginate($perPage);

        return $this->successResponse(MailResource::collection($mails)->response()->getData(true), 'Trash retrieved successfully.');
    }

    /**
     * Compose / Send / Save Draft mail.
     */
    public function store(MailStoreRequest $request): JsonResponse
    {
        $attachmentData = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                if ($file->isValid()) {
                    $originalName = $file->getClientOriginalName();
                    $mime = $file->getClientMimeType();
                    $size = $file->getSize();
                    $path = $file->store('attachments', 'public');
                    $url = asset('storage/' . $path);

                    $attachmentData[] = [
                        'name' => $originalName,
                        'path' => $path,
                        'url' => $url,
                        'mime' => $mime,
                        'size' => $size,
                    ];
                }
            }
        }

        $receiverUser = $this->findUserByEmail($request->receiver_email);
        $receiverName = $receiverUser ? $receiverUser->name : ucfirst(explode('@', $request->receiver_email)[0] ?? $request->receiver_email);

        $parentId = $request->input('parent_id');
        $threadId = null;
        if ($parentId) {
            $parentMail = Mail::find($parentId);
            if ($parentMail) {
                $threadId = $parentMail->thread_id ?: $parentMail->id;
            }
        }

        $currentUser = $request->user();
        $senderEmail = $request->input('sender_email') ?: ($currentUser ? $currentUser->email : 'user@domain.com');
        $senderName = $currentUser ? $currentUser->name : 'User';

        if ($request->filled('sender_email') && $currentUser) {
            $assigned = \App\Models\AssignedEmail::where('user_id', $currentUser->id)
                ->where('email', $request->input('sender_email'))
                ->first();
            if (!$assigned) {
                $assigned = \App\Models\AssignedEmail::where('email', $request->input('sender_email'))->first();
            }
            if ($assigned && !empty($assigned->sender_name)) {
                $senderName = $assigned->sender_name;
            }
        }

        $mail = Mail::create([
            'sender_email' => $senderEmail,
            'sender_name' => $senderName,
            'receiver_email' => $request->receiver_email,
            'receiver_name' => $receiverName,
            'subject' => $request->subject,
            'body' => $request->body,
            'attachments' => !empty($attachmentData) ? $attachmentData : null,
            'parent_id' => $parentId,
            'thread_id' => $threadId,
            'is_draft' => $request->input('is_draft', false),
            'is_read' => false,
            'is_starred' => false,
        ]);

        if (!$mail->thread_id) {
            $mail->update(['thread_id' => $mail->id]);
        }

        if (!$mail->is_draft) {
            \App\Jobs\SendMailJob::dispatch($mail)->afterResponse();
        }

        $message = $mail->is_draft ? 'Draft saved successfully.' : 'Mail sent successfully.';

        return $this->successResponse(new MailResource($mail), $message, 210);
    }

    /**
     * Display a specific mail.
     */
    public function show(Mail $mail): JsonResponse
    {
        Gate::authorize('view', $mail);

        // Mark as read when the user views it
        if (!$mail->is_read) {
            $mail->update(['is_read' => 1]);
        }

        return $this->successResponse(new MailResource($mail), 'Mail retrieved successfully.');
    }

    /**
     * Toggle Starred status.
     */
    public function toggleStarred(Mail $mail): JsonResponse
    {
        Gate::authorize('update', $mail);

        $mail->is_starred = !$mail->is_starred;
        $mail->save();

        $status = $mail->is_starred ? 'starred' : 'unstarred';

        return $this->successResponse(new MailResource($mail), "Mail {$status} successfully.");
    }

    /**
     * Toggle Read status.
     */
    public function toggleRead(Mail $mail): JsonResponse
    {
        Gate::authorize('update', $mail);

        $mail->is_read = !$mail->is_read;
        $mail->save();

        $status = $mail->is_read ? 'read' : 'unread';

        return $this->successResponse(new MailResource($mail), "Mail marked as {$status} successfully.");
    }

    /**
     * Soft delete or Force delete a mail.
     */
    public function destroy(int $id): JsonResponse
    {
        $mail = Mail::withTrashed()->findOrFail($id);
        
        Gate::authorize('delete', $mail);

        if ($mail->trashed()) {
            $mail->forceDelete();
            return $this->successResponse(null, 'Mail permanently deleted.');
        }

        $mail->delete();
        return $this->successResponse(null, 'Mail moved to trash.');
    }

    /**
     * Restore a soft deleted mail.
     */
    public function restore(int $id): JsonResponse
    {
        $mail = Mail::onlyTrashed()->findOrFail($id);

        Gate::authorize('update', $mail);

        $mail->restore();

        return $this->successResponse(new MailResource($mail), 'Mail restored from trash successfully.');
    }

    /**
     * Resolve IMAP server host and credentials from database.
     */
    protected function resolveImapAccount(): array
    {
        $emailRecord = null;
        $assignedRecord = null;
        $mailHost = null;
        $username = null;
        $password = null;

        try {
            // 1. Check emails table directly first (stores direct connection settings)
            if (class_exists(\App\Models\Email::class)) {
                $emailRecord = \App\Models\Email::where('is_active', true)
                    ->whereNotNull('password')
                    ->where('password', '!=', '')
                    ->orderByDesc('is_default')
                    ->first();
            }

            // 2. Check assigned_emails table if not found
            if (!$emailRecord && class_exists(\App\Models\AssignedEmail::class)) {
                try {
                    $assignedRecord = \App\Models\AssignedEmail::with('mailHost')
                        ->whereNotNull('password')
                        ->where('password', '!=', '')
                        ->orderByDesc('is_default')
                        ->first();
                } catch (\Throwable $aeEx) {
                    $assignedRecord = \App\Models\AssignedEmail::whereNotNull('password')
                        ->where('password', '!=', '')
                        ->orderByDesc('is_default')
                        ->first();
                }
            }

            if (method_exists($emailRecord ?? new \stdClass, 'mailHost')) {
                $mailHost = $emailRecord?->mailHost;
            }
            if (!$mailHost) {
                $mailHost = $assignedRecord?->mailHost;
            }

            $username = $emailRecord?->email ?? $assignedRecord?->email;
            $password = $emailRecord?->password ?? $assignedRecord?->password;

            if (!$mailHost && $username && empty($emailRecord?->imap_host)) {
                $domain = substr(strrchr($username, "@"), 1);
                if ($domain && class_exists(\App\Models\MailHost::class)) {
                    $mailHost = \App\Models\MailHost::where('domain_name', $domain)
                        ->orWhere('imap_host', 'LIKE', "%{$domain}%")
                        ->first();
                }
            }
            if (!$username) {
                $firstEmail = null;
                if (class_exists(\App\Models\Email::class)) {
                    $firstEmail = \App\Models\Email::first();
                }
                if (!$firstEmail && class_exists(\App\Models\AssignedEmail::class)) {
                    $firstEmail = \App\Models\AssignedEmail::first();
                }
                if ($firstEmail) {
                    $username = $firstEmail->email;
                    $password = $firstEmail->password ?? $password;
                }
            }
        } catch (\Throwable $dbEx) {
            \Illuminate\Support\Facades\Log::warning('resolveImapAccount DB query notice: ' . $dbEx->getMessage());
        }

        if (!$username) {
            $username = 'mdi2025018@gmail.com';
        }

        $host = $emailRecord?->imap_host ?: ($mailHost?->imap_host ?: 'imap.gmail.com');
        $port = (int) ($emailRecord?->imap_port ?: ($mailHost?->imap_port ?: 993));
        $encryption = $emailRecord?->imap_encryption ?: ($mailHost?->imap_encryption ?: 'ssl');

        return [
            'host' => $host,
            'port' => $port,
            'encryption' => $encryption,
            'username' => $username,
            'password' => $password ?: '',
        ];
    }

    /**
     * Helper to find a user by email, checking emails table connection first.
     */
    protected function findUserByEmail(?string $email): ?\App\Models\User
    {
        if (empty($email)) return null;
        try {
            $emailRow = \App\Models\Email::where('email', strtolower(trim($email)))->first();
            if ($emailRow && $emailRow->user) {
                return $emailRow->user;
            }
            if (\Illuminate\Support\Facades\Schema::hasTable('users') && \Illuminate\Support\Facades\Schema::hasColumn('users', 'email')) {
                return \App\Models\User::where('email', strtolower(trim($email)))->first();
            }
        } catch (\Throwable $e) {}
        return null;
    }
}
