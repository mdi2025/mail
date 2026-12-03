<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request)
    {
        $parentMail = $this->parent;

        return [
            'id' => $this->id,
            'parent_id' => $this->parent_id,
            'thread_id' => $this->thread_id ?: $this->id,
            'sender_email' => $this->sender_email,
            'sender_name' => $this->sender_name,
            'receiver_email' => $this->receiver_email,
            'receiver_name' => $this->receiver_name,
            'subject' => $this->subject,
            'body' => $this->body,
            'is_read' => (bool) $this->is_read,
            'is_starred' => (bool) $this->is_starred,
            'is_draft' => (bool) $this->is_draft,
            'has_attachments' => !empty($this->attachments),
            'attachments' => $this->attachments ?? [],
            'sender' => $this->sender_name ?: $this->sender_email,
            'receiver' => $this->receiver_name ?: $this->receiver_email,
            'parent_mail' => $parentMail ? [
                'id' => $parentMail->id,
                'sender_name' => $parentMail->sender_name ?: $parentMail->sender_email,
                'sender_email' => $parentMail->sender_email,
                'subject' => $parentMail->subject,
                'preview' => \Illuminate\Support\Str::limit(strip_tags($parentMail->body), 100),
                'full_date' => ($parentMail->received_at ?? $parentMail->created_at)?->format('M d, Y \a\t h:i A'),
            ] : null,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
