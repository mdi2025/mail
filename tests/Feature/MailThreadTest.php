<?php

namespace Tests\Feature;

use App\Models\Mail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MailThreadTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_send_reply_and_link_parent_and_thread_id(): void
    {
        $user = User::factory()->create(['email' => 'sender@example.com']);
        $recipient = User::factory()->create(['email' => 'receiver@example.com']);

        // Create parent mail
        $parentMail = Mail::create([
            'sender_email' => $user->email,
            'sender_name' => $user->name,
            'receiver_email' => $recipient->email,
            'receiver_name' => $recipient->name,
            'subject' => 'Project Kickoff',
            'body' => 'Hello team, welcome to the project.',
            'is_draft' => false,
            'is_read' => true,
        ]);
        $parentMail->update(['thread_id' => $parentMail->id]);

        // Send reply
        $response = $this->actingAs($recipient)
            ->postJson('/api/mails', [
                'parent_id' => $parentMail->id,
                'receiver_email' => $user->email,
                'subject' => 'Re: Project Kickoff',
                'body' => 'Thanks! Excited to join.',
            ]);

        $response->assertStatus(210);
        $replyData = $response->json('data');

        $this->assertEquals($parentMail->id, $replyData['parent_id']);
        $this->assertEquals($parentMail->id, $replyData['thread_id']);
        $this->assertEquals($parentMail->id, $replyData['parent_mail']['id']);
    }
}
