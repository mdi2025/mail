<?php

namespace App\Jobs;

use App\Models\Mail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail as MailFacade;

class SendMailJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public Mail $mail)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $mail = $this->mail;
            MailFacade::html($mail->body ?? '', function ($message) use ($mail) {
                $message->to($mail->receiver_email)
                        ->subject($mail->subject ?? '(No Subject)');

                if (!empty($mail->attachments) && is_array($mail->attachments)) {
                    foreach ($mail->attachments as $attachment) {
                        if (!empty($attachment['path'])) {
                            $filePath = storage_path('app/public/' . $attachment['path']);
                            if (file_exists($filePath)) {
                                $options = [];
                                if (!empty($attachment['name'])) {
                                    $options['as'] = $attachment['name'];
                                }
                                if (!empty($attachment['mime'])) {
                                    $options['mime'] = $attachment['mime'];
                                }
                                $message->attach($filePath, $options);
                            }
                        }
                    }
                }
            });
        } catch (\Exception $e) {
            Log::error('SendMailJob failed to send SMTP email: ' . $e->getMessage(), [
                'mail_id' => $this->mail->id,
            ]);
        }
    }
}
