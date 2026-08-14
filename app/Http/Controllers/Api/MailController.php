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
    public function syncGmail(Request $request): JsonResponse
    {
        try {
            /** @var \Webklex\PHPIMAP\Client $client */
            $client = \Webklex\IMAP\Facades\Client::account('default');
            $client->connect();
            $highestUid = \App\Models\Mail::max('imap_uid') ?? 0;
            
            error_log("--- IMAP SYNC TRIGGERED ---");
            error_log("Highest UID in database: " . $highestUid);
            
            $inbox = $client->getFolder('INBOX');
            
            // This is the fastest method: it asks Gmail for all UIDs, filters them instantly in memory, 
            // and only downloads the specific messages that are strictly greater than our highest UID.
            $messages = $inbox->query()->getByUidGreater($highestUid);
            
            error_log("Found " . $messages->count() . " new emails!");
            
            foreach($messages as $message) {
                $uid = $message->getUid();
                error_log("Downloading new email with UID: " . $uid);

                $subject = mb_decode_mimeheader((string) ($message->getSubject()[0] ?? '(No Subject)'));
                $body = $message->getHTMLBody() ?? $message->getTextBody();
                
                $dateObj = $message->getDate()[0] ?? now();
                $receivedAt = \Carbon\Carbon::parse($dateObj);
                
                $user = auth()->user();
                $receiverEmail = $user ? $user->email : 'admin@example.com';
                $receiverName = $user ? $user->name : 'Admin';
                
                $fromObj = $message->getFrom()[0] ?? null;
                $senderEmail = $fromObj ? mb_decode_mimeheader((string) ($fromObj->mail ?? 'unknown@example.com')) : 'unknown@example.com';
                $senderName = $fromObj ? mb_decode_mimeheader((string) ($fromObj->personal ?? '')) : '';
                
                if (empty($senderName)) {
                    $senderUser = \App\Models\User::where('email', $senderEmail)->first();
                    if ($senderUser) {
                        $senderName = $senderUser->name;
                    } else {
                        $senderName = ucfirst(explode('@', $senderEmail)[0] ?? $senderEmail);
                    }
                }

                \App\Models\Mail::firstOrCreate([
                    'imap_uid' => $uid,
                    'receiver_email' => $receiverEmail,
                ], [
                    'sender_email' => $senderEmail,
                    'sender_name' => $senderName,
                    'receiver_name' => $receiverName,
                    'subject' => $subject,
                    'body' => $body,
                    'received_at' => $receivedAt,
                    'is_read' => $message->hasFlag('SEEN'),
                    'is_starred' => $message->hasFlag('FLAGGED'),
                    'is_draft' => false,
                ]);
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
    public function getAllMails(Request $request): JsonResponse
    {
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
                    $senderUser = \App\Models\User::where('email', $mail->sender_email)->first();
                    $senderName = $senderUser ? $senderUser->name : ucfirst(explode('@', $mail->sender_email)[0] ?? $mail->sender_email);
                    $mail->update(['sender_name' => $senderName]);
                }

                $receiverName = $mail->receiver_name;
                if (empty($receiverName)) {
                    $receiverUser = \App\Models\User::where('email', $mail->receiver_email)->first();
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
                    'tags' => []
                ];
            }
            
            $perPage = (int) $request->input('per_page', 0);
            if ($perPage > 0) {
                $page = (int) $request->input('page', 1);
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

        $receiverUser = \App\Models\User::where('email', $request->receiver_email)->first();
        $receiverName = $receiverUser ? $receiverUser->name : ucfirst(explode('@', $request->receiver_email)[0] ?? $request->receiver_email);

        $mail = Mail::create([
            'sender_email' => $request->user()->email,
            'sender_name' => $request->user()->name,
            'receiver_email' => $request->receiver_email,
            'receiver_name' => $receiverName,
            'subject' => $request->subject,
            'body' => $request->body,
            'attachments' => !empty($attachmentData) ? $attachmentData : null,
            'is_draft' => $request->input('is_draft', false),
            'is_read' => false,
            'is_starred' => false,
        ]);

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
}
