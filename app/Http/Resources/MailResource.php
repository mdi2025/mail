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
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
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
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
