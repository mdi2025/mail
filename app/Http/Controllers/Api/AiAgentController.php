<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mail;
use App\Services\OllamaAgentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AiAgentController extends Controller
{
    public function __construct(protected OllamaAgentService $ollama)
    {
    }

    /**
     * Check Ollama status and available models.
     */
    public function status(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->ollama->getStatus(),
        ]);
    }

    /**
     * Generate an AI agentic overview of the mailbox or answer a question about the emails.
     */
    public function mailboxOverview(Request $request): JsonResponse
    {
        $request->validate([
            'folder' => ['nullable', 'string', 'max:50'],
            'question' => ['nullable', 'string', 'max:1000'],
            'model' => ['nullable', 'string', 'max:100'],
            'mail_ids' => ['nullable', 'array'],
            'mail_ids.*' => ['integer'],
            'history' => ['nullable', 'array'],
            'refresh' => ['nullable', 'boolean'],
        ]);

        try {
            $folder = strtolower((string) $request->input('folder', 'inbox'));
            $question = $request->input('question');
            $requestedModel = $request->input('model');
            $mailIds = $request->input('mail_ids');
            $history = $request->input('history', []);
            $forceRefresh = (bool) $request->input('refresh', false);

            $payload = $this->fetchMailboxPayload($request, $folder, 8);

            // Cache structured overview for 5 minutes unless a question is asked or refresh is requested
            if (($question === null || trim((string) $question) === '') && !$forceRefresh) {
                $userId = $request->user()?->id ?? 0;
                $topId = $payload[0]['id'] ?? 0;
                $unreadCount = count(array_filter($payload, fn ($m) => empty($m['is_read'])));
                $cacheKey = "ai_overview_{$userId}_{$folder}_{$topId}_" . count($payload) . "_{$unreadCount}";

                $result = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($payload, $folder, $requestedModel) {
                    return $this->ollama->analyzeMailbox($payload, $folder, null, $requestedModel);
                });
            } else {
                $result = $this->ollama->analyzeMailbox($payload, $folder, $question, $requestedModel, is_array($history) ? $history : []);
            }

            return response()->json([
                'success' => true,
                'data' => $result,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Stream AI chat responses word-by-word for instant UI feedback.
     */
    public function streamChat(Request $request): StreamedResponse
    {
        $request->validate([
            'folder' => ['nullable', 'string', 'max:50'],
            'question' => ['required', 'string', 'max:1000'],
            'model' => ['nullable', 'string', 'max:100'],
            'mail_ids' => ['nullable', 'array'],
            'mail_ids.*' => ['integer'],
            'history' => ['nullable', 'array'],
        ]);

        $folder = strtolower((string) $request->input('folder', 'inbox'));
        $question = (string) $request->input('question');
        $requestedModel = $request->input('model');
        $mailIds = $request->input('mail_ids');
        $history = is_array($request->input('history')) ? $request->input('history') : [];
        $payload = $this->fetchMailboxPayload($request, $folder, 8);

        return response()->stream(function () use ($payload, $folder, $question, $history, $requestedModel) {
            @ini_set('output_buffering', 'off');
            @ini_set('zlib.output_compression', '0');

            try {
                $this->ollama->streamMailboxChat($payload, $folder, $question, $history, $requestedModel, function (string $chunk) {
                    echo $chunk;
                    if (ob_get_level() > 0) {
                        @ob_flush();
                    }
                    flush();
                });
            } catch (\Throwable $e) {
                echo "\n[Error: " . $e->getMessage() . "]";
                if (ob_get_level() > 0) {
                    @ob_flush();
                }
                flush();
            }
        }, 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    /**
     * Summarize a single email or its full thread and suggest a reply.
     */
    public function threadOverview(Request $request, int $mailId): JsonResponse
    {
        $request->validate([
            'model' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            $mail = Mail::withTrashed()->findOrFail($mailId);
            $threadId = $mail->thread_id ?: $mail->id;

            $threadMails = Mail::withTrashed()
                ->where(function ($q) use ($threadId, $mail) {
                    $q->where('thread_id', $threadId)
                        ->orWhere('id', $mail->id);
                })
                ->orderBy('received_at')
                ->orderBy('created_at')
                ->get();

            $payload = $threadMails->map(function (Mail $m) {
                $date = $m->received_at ?? $m->created_at;
                return [
                    'id' => $m->id,
                    'sender_name' => $m->sender_name ?: $m->sender_email,
                    'sender_email' => $m->sender_email,
                    'subject' => $m->subject ?: '(No Subject)',
                    'body' => $m->body ?: '',
                    'date' => $date ? $date->format('M d, Y h:i A') : '',
                ];
            })->values()->all();

            $result = $this->ollama->summarizeThread($payload, $request->input('model'));

            return response()->json([
                'success' => true,
                'data' => $result,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Fetch the user's latest 5-10 emails directly from the database.
     */
    protected function fetchMailboxPayload(Request $request, string $folder, int $limit = 8): array
    {
        $user = $request->user();

        $query = $folder === 'trash'
            ? Mail::onlyTrashed()
            : Mail::query();

        if ($folder === 'drafts') {
            $query->where('is_draft', true);
        } elseif ($folder === 'sent') {
            $query->where('is_draft', false);
            if ($user && $user->email) {
                $query->where('sender_email', $user->email);
            }
        } elseif ($folder === 'starred') {
            $query->where('is_starred', true)->where('is_draft', false);
        } else {
            $query->where('is_draft', false);
            if ($user && $user->email) {
                $query->where(function ($q) use ($user) {
                    $q->where('receiver_email', $user->email)
                        ->orWhere('sender_email', '!=', $user->email);
                });
            }
        }

        $mails = $query
            ->orderByDesc('received_at')
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();

        return $mails->map(function (Mail $mail) {
            $date = $mail->received_at ?? $mail->created_at;
            return [
                'id' => $mail->id,
                'sender_name' => $mail->sender_name ?: $mail->sender_email,
                'sender_email' => $mail->sender_email,
                'receiver_email' => $mail->receiver_email,
                'subject' => $mail->subject ?: '(No Subject)',
                'body' => $mail->body ?: '',
                'date' => $date ? $date->format('M d, Y h:i A') : '',
                'is_read' => (bool) $mail->is_read,
                'is_starred' => (bool) $mail->is_starred,
            ];
        })->values()->all();
    }
}
