<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OllamaAgentService
{
    protected string $baseUrl;
    protected string $model;
    protected int $timeout;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.ollama.url', 'http://127.0.0.1:11434'), '/');
        $this->model = (string) config('services.ollama.model', 'llama3.2:1b');
        $this->timeout = (int) config('services.ollama.timeout', 120);
    }

    /**
     * Check if Ollama is running and return available models.
     */
    public function getStatus(): array
    {
        try {
            $response = Http::timeout(5)->get("{$this->baseUrl}/api/tags");
            if (!$response->successful()) {
                return [
                    'online' => false,
                    'model' => $this->model,
                    'models' => [],
                    'error' => 'Ollama responded with HTTP ' . $response->status(),
                ];
            }

            $models = collect($response->json('models', []))
                ->pluck('name')
                ->filter()
                ->values()
                ->all();

            $activeModel = $this->resolveModel($models);

            return [
                'online' => true,
                'model' => $activeModel,
                'models' => $models,
                'error' => null,
            ];
        } catch (\Throwable $e) {
            return [
                'online' => false,
                'model' => $this->model,
                'models' => [],
                'error' => 'Cannot connect to Ollama at ' . $this->baseUrl . '. Ensure Ollama is running (`ollama serve`).',
            ];
        }
    }

    /**
     * Resolve which installed Ollama model to use.
     */
    protected function resolveModel(?array $availableModels = null): string
    {
        if ($availableModels === null) {
            try {
                $res = Http::timeout(4)->get("{$this->baseUrl}/api/tags");
                if ($res->successful()) {
                    $availableModels = collect($res->json('models', []))->pluck('name')->filter()->values()->all();
                }
            } catch (\Throwable $e) {
                $availableModels = [];
            }
        }

        if (empty($availableModels)) {
            return $this->model;
        }

        if (in_array($this->model, $availableModels, true)) {
            return $this->model;
        }

        // Prefer llama3.2 variants if available, otherwise first non-tutor model, otherwise first model
        foreach ($availableModels as $m) {
            if (str_contains($m, 'llama3.2')) {
                return $m;
            }
        }

        return $availableModels[0];
    }

    /**
     * Extract readable plain text from an HTML email body, stripping <head>, <style>, <script>, and comments.
     */
    protected function extractPlainText(string $html): string
    {
        if ($html === '') {
            return '';
        }

        // Remove <head>, <style>, <script>, <noscript>, <xml> blocks and HTML comments before strip_tags
        $clean = preg_replace('/<!--[\s\S]*?-->/i', ' ', $html);
        $clean = preg_replace('/<(head|style|script|noscript|xml)\b[^>]*>[\s\S]*?<\/\1>/i', ' ', (string) $clean);
        // Add spaces around block/break tags so adjacent words don't concatenate
        $clean = preg_replace('/<\/?(?:p|div|br|li|tr|td|th|h[1-6]|blockquote|section|article)\b[^>]*>/i', ' ', (string) $clean);
        $clean = strip_tags((string) $clean);
        $clean = html_entity_decode($clean, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim((string) preg_replace('/\s+/', ' ', $clean));
    }

    /**
     * Build a clean, plain-text email digest that small local models (1B-3B) understand accurately.
     */
    protected function buildDigest(array $emails, int $limit = 8, int $snippetLimit = 280): array
    {
        $digestLines = [];
        $sliced = array_slice($emails, 0, $limit);
        foreach ($sliced as $idx => $mail) {
            $num = $idx + 1;
            $status = !empty($mail['is_read']) ? 'Read' : 'Unread';
            $sender = trim(($mail['sender_name'] ?? '') . ' <' . ($mail['sender_email'] ?? '') . '>');
            $subject = $mail['subject'] ?? '(No Subject)';
            $date = $mail['date'] ?? '';
            $plainBody = $this->extractPlainText((string) ($mail['body'] ?? ''));
            $snippet = Str::limit($plainBody, $snippetLimit);

            $digestLines[] = "Email {$num} ({$status}, {$date}):\nFrom: {$sender}\nSubject: {$subject}\nContent: {$snippet}";
        }

        return [
            'text' => implode("\n\n", $digestLines),
            'analyzed' => count($sliced),
            'total' => count($emails),
            'unread' => count(array_filter($emails, fn ($m) => empty($m['is_read']))),
        ];
    }

    /**
     * Filter emails if the user's question specifically names a sender or subject keyword (e.g. "wellfound").
     */
    protected function filterRelevantEmails(array $emails, string $question): array
    {
        $stopWords = ['the', 'and', 'for', 'with', 'about', 'from', 'one', 'mail', 'mails', 'email', 'emails', 'show', 'tell', 'give', 'summarize', 'summary', 'latest', 'last', 'please', 'what', 'which', 'are', 'is', 'my', 'me', 'in', 'of', 'to', 'a', 'an'];
        $words = preg_split('/\s+/', strtolower(trim($question)));
        $keywords = array_values(array_filter($words, fn ($w) => strlen($w) >= 3 && !in_array($w, $stopWords, true)));

        if (empty($keywords)) {
            return $emails;
        }

        $matched = array_values(array_filter($emails, function ($mail) use ($keywords) {
            $haystack = strtolower(
                ($mail['sender_name'] ?? '') . ' ' .
                ($mail['sender_email'] ?? '') . ' ' .
                ($mail['subject'] ?? '') . ' ' .
                $this->extractPlainText((string) ($mail['body'] ?? ''))
            );
            foreach ($keywords as $kw) {
                if (str_contains($haystack, $kw)) {
                    return true;
                }
            }
            return false;
        }));

        return !empty($matched) ? $matched : $emails;
    }

    /**
     * Extract an explicit email count requested by the user (e.g. "last 2", "last two emails").
     */
    protected function extractRequestedCount(string $question): ?int
    {
        $q = strtolower($question);
        $wordMap = [
            'one' => 1, 'two' => 2, 'three' => 3, 'four' => 4, 'five' => 5,
            'six' => 6, 'seven' => 7, 'eight' => 8, 'nine' => 9, 'ten' => 10,
        ];

        if (preg_match('/\b(?:last|latest|recent|top|first)\s+(\d{1,2})\b/', $q, $m)) {
            return max(1, min(10, (int) $m[1]));
        }

        if (preg_match('/\b(?:last|latest|recent|top|first)\s+(one|two|three|four|five|six|seven|eight|nine|ten)\b/', $q, $m)) {
            return $wordMap[$m[1]];
        }

        if (preg_match('/\b(\d{1,2})\s+(?:emails?|mails?)\b/', $q, $m)) {
            return max(1, min(10, (int) $m[1]));
        }

        if (preg_match('/\b(one|two|three|four|five|six|seven|eight|nine|ten)\s+(?:emails?|mails?)\b/', $q, $m)) {
            return $wordMap[$m[1]];
        }

        return null;
    }

    /**
     * Check if the user only sent a basic greeting.
     */
    protected function isGreeting(string $question): bool
    {
        $clean = trim(preg_replace('/[^a-z\s]/', '', strtolower($question)));
        if (in_array(str_replace(' ', '', $clean), ['hi', 'hii', 'hello', 'hey', 'heyy', 'yo', 'hola', 'namaste'], true)) {
            return true;
        }
        return (bool) preg_match('/^(hi|hello|hey|namaste)\b.*(how are you|kya haal|haal hai|kaise ho|there)?$/', $clean)
            && !preg_match('/\b(mail|mails|email|emails|inbox|summarize|summary|unread|from)\b/', $clean);
    }

    /**
     * Build chat messages array with optional conversation history.
     */
    protected function buildChatMessages(string $systemPrompt, string $contextPrompt, string $question, array $history = []): array
    {
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt . "\n\n" . $contextPrompt],
        ];

        foreach (array_slice($history, -6) as $msg) {
            $role = ($msg['role'] ?? '') === 'user' ? 'user' : 'assistant';
            $text = trim((string) ($msg['text'] ?? ''));
            if ($text !== '') {
                $messages[] = ['role' => $role, 'content' => Str::limit($text, 400)];
            }
        }

        $messages[] = ['role' => 'user', 'content' => $question];

        return $messages;
    }

    /**
     * Generate an agentic overview of a list of emails, or answer a specific question about them.
     */
    public function analyzeMailbox(array $emails, string $folder = 'inbox', ?string $question = null, ?string $requestedModel = null, array $history = []): array
    {
        $model = $requestedModel ?: $this->resolveModel();

        if (empty($emails)) {
            return [
                'model' => $model,
                'mode' => $question ? 'qa' : 'overview',
                'overview' => 'There are no emails in this ' . $folder . ' view to analyze.',
                'priority_items' => [],
                'action_items' => [],
                'categories' => [],
                'answer' => $question ? 'No emails were found in this view to answer your question.' : null,
            ];
        }

        $digest = $this->buildDigest($emails);
        $digestText = $digest['text'];
        $totalCount = $digest['total'];
        $unreadCount = $digest['unread'];

        if ($question !== null && trim($question) !== '') {
            if ($this->isGreeting($question)) {
                return [
                    'model' => $model,
                    'mode' => 'qa',
                    'answer' => "Hi! I have your latest " . count($emails) . " emails ready. Ask me to \"summarize my emails\" or ask about a specific sender.",
                ];
            }

            $requestedCount = $this->extractRequestedCount($question) ?? 8;
            $relevantEmails = array_slice($this->filterRelevantEmails($emails, $question), 0, $requestedCount);
            $snippetLimit = $requestedCount <= 3 ? 500 : 280;
            $digest = $this->buildDigest($relevantEmails, $requestedCount, $snippetLimit);
            $systemPrompt = "You summarize the user's emails from the database. For each email, write a concise bullet point mentioning Email 1, Email 2, etc., the Sender, Subject, and a 1-2 sentence plain-English summary of what the email says. Do not copy raw formatting verbatim or invent facts.";
            $contextPrompt = "Latest emails:\n\n{$digest['text']}";
            $messages = $this->buildChatMessages($systemPrompt, $contextPrompt, $question, $history);

            $rawReply = $this->chatMessages($model, $messages, false);

            return [
                'model' => $model,
                'mode' => 'qa',
                'answer' => trim($rawReply),
            ];
        }

        $systemPrompt = <<<PROMPT
You are an agentic AI email analyst. Analyze the user's mailbox and return ONLY a valid JSON object with no extra text.
Required JSON schema:
{
  "overview": "2-3 sentence executive summary of the mailbox, highlighting key themes and unread items.",
  "priority_items": [
    {
      "mail_id": 123,
      "subject": "Email subject",
      "sender": "Sender name or email",
      "urgency": "high|medium|low",
      "reason": "Short reason why this needs attention"
    }
  ],
  "action_items": [
    "Short actionable next step for the user"
  ],
  "categories": [
    {
      "name": "Category name (e.g. Work, Billing, Updates, Personal)",
      "count": 2
    }
  ]
}
Keep priority_items to at most 4 items and action_items to at most 5 items. Use exact mail_id numbers from the input.
PROMPT;

        $userPrompt = "Folder: {$folder} | Total emails: {$totalCount} | Unread: {$unreadCount}\n\nEmails:\n{$digestText}";

        $raw = $this->chat($model, $systemPrompt, $userPrompt, true);
        $parsed = $this->parseJsonResponse($raw);

        if ($parsed && isset($parsed['overview'])) {
            return [
                'model' => $model,
                'mode' => 'overview',
                'overview' => (string) ($parsed['overview'] ?? ''),
                'priority_items' => is_array($parsed['priority_items'] ?? null) ? array_slice($parsed['priority_items'], 0, 5) : [],
                'action_items' => is_array($parsed['action_items'] ?? null) ? array_slice($parsed['action_items'], 0, 6) : [],
                'categories' => is_array($parsed['categories'] ?? null) ? array_slice($parsed['categories'], 0, 6) : [],
                'stats' => [
                    'analyzed' => $digest['analyzed'],
                    'total' => $totalCount,
                    'unread' => $unreadCount,
                ],
            ];
        }

        // Graceful fallback if smaller model returned plain text instead of strict JSON
        return [
            'model' => $model,
            'mode' => 'overview',
            'overview' => trim(strip_tags($raw)) ?: 'Summary generated.',
            'priority_items' => [],
            'action_items' => [],
            'categories' => [],
            'stats' => [
                'analyzed' => $digest['analyzed'],
                'total' => $totalCount,
                'unread' => $unreadCount,
            ],
        ];
    }

    /**
     * Stream a chat response token-by-token from Ollama for instant UI updates.
     */
    public function streamMailboxChat(array $emails, string $folder, string $question, array $history = [], ?string $requestedModel = null, ?callable $onChunk = null): void
    {
        $model = $requestedModel ?: $this->resolveModel();

        if (empty($emails)) {
            if ($onChunk) {
                $onChunk('No emails were found in your ' . $folder . ' database.');
            }
            return;
        }

        if ($this->isGreeting($question)) {
            if ($onChunk) {
                $onChunk("Hi! I have your latest " . count($emails) . " emails ready. Ask me to \"summarize my emails\" or ask about a specific sender.");
            }
            return;
        }

        $requestedCount = $this->extractRequestedCount($question) ?? 8;
        $relevantEmails = array_slice($this->filterRelevantEmails($emails, $question), 0, $requestedCount);
        $snippetLimit = $requestedCount <= 3 ? 500 : 280;
        $digest = $this->buildDigest($relevantEmails, $requestedCount, $snippetLimit);
        $systemPrompt = "You summarize the user's emails from the database. For each email, write a concise bullet point mentioning Email 1, Email 2, etc., the Sender, Subject, and a 1-2 sentence plain-English summary of what the email says. Do not copy raw formatting verbatim or invent facts.";
        $contextPrompt = "Latest emails:\n\n{$digest['text']}";
        $messages = $this->buildChatMessages($systemPrompt, $contextPrompt, $question, $history);

        $emailMap = [];
        foreach ($relevantEmails as $idx => $m) {
            $emailMap[] = [
                'num' => $idx + 1,
                'id' => $m['id'],
                'subject' => Str::limit((string) ($m['subject'] ?? '(No Subject)'), 42),
                'sender' => (string) ($m['sender_name'] ?: ($m['sender_email'] ?? 'Sender')),
            ];
        }

        $payload = json_encode([
            'model' => $model,
            'stream' => true,
            'keep_alive' => '30m',
            'messages' => $messages,
            'options' => [
                'temperature' => 0.2,
                'num_ctx' => 2048,
                'num_predict' => 512,
            ],
        ]);

        $ch = curl_init("{$this->baseUrl}/api/chat");
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_RETURNTRANSFER => false,
            CURLOPT_WRITEFUNCTION => function ($curl, $data) use ($onChunk) {
                $lines = explode("\n", $data);
                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line === '') {
                        continue;
                    }
                    $json = json_decode($line, true);
                    if (is_array($json) && isset($json['message']['content']) && $onChunk) {
                        $onChunk((string) $json['message']['content']);
                    }
                }
                return strlen($data);
            },
        ]);

        $ok = curl_exec($ch);
        $err = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($ok === false || ($httpCode >= 400 && $httpCode !== 0)) {
            throw new \RuntimeException($err ?: ('Ollama streaming error (HTTP ' . $httpCode . '). Make sure `ollama serve` is running.'));
        }

        if ($onChunk && !empty($emailMap)) {
            $onChunk("\n__EMAIL_MAP__:" . json_encode($emailMap));
        }
    }

    /**
     * Summarize a single email or email thread and suggest a reply.
     */
    public function summarizeThread(array $threadMails, ?string $requestedModel = null): array
    {
        $model = $requestedModel ?: $this->resolveModel();

        $parts = [];
        foreach (array_slice($threadMails, -8) as $idx => $mail) {
            $num = $idx + 1;
            $sender = trim(($mail['sender_name'] ?? '') . ' <' . ($mail['sender_email'] ?? '') . '>');
            $subject = $mail['subject'] ?? '(No Subject)';
            $date = $mail['date'] ?? '';
            $body = Str::limit($this->extractPlainText((string) ($mail['body'] ?? '')), 900);

            $parts[] = "Message {$num} ({$date})\nFrom: {$sender}\nSubject: {$subject}\nBody: {$body}";
        }

        $threadText = implode("\n\n---\n\n", $parts);

        $systemPrompt = <<<PROMPT
You are an AI email assistant. Summarize this email thread and return ONLY a valid JSON object:
{
  "summary": "Concise 2-sentence summary of the email/thread.",
  "key_points": ["Key point 1", "Key point 2"],
  "action_items": ["Action needed (or empty array if none)"],
  "suggested_reply": "A polite, concise, ready-to-send reply draft."
}
PROMPT;

        $raw = $this->chat($model, $systemPrompt, $threadText, true);
        $parsed = $this->parseJsonResponse($raw);

        if ($parsed && isset($parsed['summary'])) {
            return [
                'model' => $model,
                'summary' => (string) ($parsed['summary'] ?? ''),
                'key_points' => is_array($parsed['key_points'] ?? null) ? $parsed['key_points'] : [],
                'action_items' => is_array($parsed['action_items'] ?? null) ? $parsed['action_items'] : [],
                'suggested_reply' => (string) ($parsed['suggested_reply'] ?? ''),
            ];
        }

        return [
            'model' => $model,
            'summary' => trim(strip_tags($raw)) ?: 'Unable to summarize this email.',
            'key_points' => [],
            'action_items' => [],
            'suggested_reply' => '',
        ];
    }

    /**
     * Send a chat completion request to Ollama.
     */
    protected function chat(string $model, string $systemPrompt, string $userPrompt, bool $expectJson = false): string
    {
        return $this->chatMessages($model, [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $userPrompt],
        ], $expectJson);
    }

    /**
     * Send a multi-turn chat completion request to Ollama with keep_alive and tuned options.
     */
    protected function chatMessages(string $model, array $messages, bool $expectJson = false): string
    {
        $payload = [
            'model' => $model,
            'stream' => false,
            'keep_alive' => '30m',
            'messages' => $messages,
            'options' => [
                'temperature' => 0.2,
                'num_ctx' => 2048,
                'num_predict' => 512,
            ],
        ];

        if ($expectJson) {
            $payload['format'] = 'json';
        }

        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->baseUrl}/api/chat", $payload);

            if (!$response->successful()) {
                $errBody = $response->json('error') ?? $response->body();
                throw new \RuntimeException('Ollama API error (' . $response->status() . '): ' . $errBody);
            }

            return (string) ($response->json('message.content') ?? '');
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('Ollama connection error: ' . $e->getMessage());
            throw new \RuntimeException('Could not connect to Ollama at ' . $this->baseUrl . '. Make sure Ollama is running (`ollama serve`).');
        }
    }

    /**
     * Extract and decode JSON from LLM output safely.
     */
    protected function parseJsonResponse(string $raw): ?array
    {
        $cleaned = trim($raw);
        $cleaned = preg_replace('/^```json\s*/i', '', $cleaned);
        $cleaned = preg_replace('/^```\s*/i', '', $cleaned);
        $cleaned = preg_replace('/\s*```$/', '', $cleaned);

        $decoded = json_decode($cleaned, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }

        // Try extracting first {...} block
        if (preg_match('/\{.*\}/s', $cleaned, $matches)) {
            $decoded = json_decode($matches[0], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
        }

        return null;
    }
}
