<?php

namespace App\Jobs;

use App\Models\AssignedEmail;
use App\Models\Email;
use App\Models\Mail;
use App\Models\MailHost;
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
            $senderEmail = $mail->sender_email;

            // 1. Resolve SMTP host and credentials from database
            $emailConfig = $this->resolveSenderSmtpConfig($senderEmail);

            $fromAddress = $senderEmail ?: ($emailConfig['username'] ?? config('mail.from.address'));
            $fromName = $mail->sender_name ?: ($emailConfig['name'] ?? config('mail.from.name', 'MDI'));

            // 2. Build dynamic SMTP mailer from database credentials
            $mailerToUse = null;
            if (!empty($emailConfig['host']) && !empty($emailConfig['username']) && !empty($emailConfig['password'])) {
                try {
                    $mailerToUse = MailFacade::build([
                        'transport' => 'smtp',
                        'host' => $emailConfig['host'],
                        'port' => (int) ($emailConfig['port'] ?? 587),
                        'encryption' => $emailConfig['encryption'] ?? 'tls',
                        'username' => $emailConfig['username'],
                        'password' => $emailConfig['password'],
                        'timeout' => 30,
                    ]);
                } catch (\Throwable $buildEx) {
                    Log::warning('SendMailJob: Failed to build dynamic SMTP transport, falling back to default: ' . $buildEx->getMessage());
                }
            }

            // Fallback to default facade mailer if dynamic mailer could not be built
            if (!$mailerToUse) {
                $mailerToUse = MailFacade::mailer('smtp');
            }

            $mailerToUse->html($mail->body ?? '', function ($message) use ($mail, $fromAddress, $fromName) {
                if ($fromAddress) {
                    $message->from($fromAddress, $fromName ?: null);
                }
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
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Resolve SMTP host and credentials from database.
     */
    protected function resolveSenderSmtpConfig(?string $senderEmail): array
    {
        $config = [];

        // If no sender email given, pick default from database
        if (!$senderEmail) {
            $defaultRecord = null;
            if (class_exists(Email::class)) {
                $defaultRecord = Email::where('is_default', true)->where('is_active', true)->first();
            }
            if (!$defaultRecord && class_exists(AssignedEmail::class)) {
                $defaultRecord = AssignedEmail::where('is_default', true)->first();
            }
            if ($defaultRecord) {
                $senderEmail = $defaultRecord->email;
            }
        }

        if (!$senderEmail) {
            return $config;
        }

        $emailRecord = null;
        $assignedRecord = null;
        $mailHost = null;
        $password = null;

        try {
            // 1. Try to find in Email model (direct columns on emails table)
            if (class_exists(Email::class)) {
                $emailRecord = Email::where('email', $senderEmail)->first();
            }

            // 2. Try to find in AssignedEmail model
            if (class_exists(AssignedEmail::class)) {
                try {
                    $assignedRecord = AssignedEmail::with('mailHost')->where('email', $senderEmail)->first();
                } catch (\Throwable $aeEx) {
                    $assignedRecord = AssignedEmail::where('email', $senderEmail)->first();
                }
            }

            $password = $emailRecord?->password ?? $assignedRecord?->password;
            if (method_exists($emailRecord ?? new \stdClass, 'mailHost')) {
                $mailHost = $emailRecord?->mailHost;
            }
            if (!$mailHost) {
                $mailHost = $assignedRecord?->mailHost;
            }

            // 3. If mailHost is not linked yet and direct host not present, search MailHost by domain
            if (!$mailHost && empty($emailRecord?->smtp_host)) {
                $domain = substr(strrchr($senderEmail, "@"), 1);
                if ($domain && class_exists(MailHost::class)) {
                    $mailHost = MailHost::where('domain_name', $domain)
                        ->orWhere('smtp_host', 'LIKE', "%{$domain}%")
                        ->first();
                }
            }

            // 4. Fallback password lookup if password wasn't populated on this specific record
            if (empty($password)) {
                $fallbackRecord = null;
                if (class_exists(Email::class)) {
                    $fallbackRecord = Email::whereNotNull('password')->where('password', '!=', '')->first();
                }
                if (!$fallbackRecord && class_exists(AssignedEmail::class)) {
                    $fallbackRecord = AssignedEmail::whereNotNull('password')->where('password', '!=', '')->first();
                }
                if ($fallbackRecord) {
                    $password = $fallbackRecord->password;
                }
            }
        } catch (\Throwable $dbEx) {
            Log::warning('resolveSenderSmtpConfig DB query notice: ' . $dbEx->getMessage());
        }

        $config['host'] = $emailRecord?->smtp_host ?: ($mailHost?->smtp_host ?: 'smtp.gmail.com');
        $config['port'] = (int) ($emailRecord?->smtp_port ?: ($mailHost?->smtp_port ?: 587));
        $config['encryption'] = $emailRecord?->smtp_encryption ?: ($mailHost?->smtp_encryption ?: 'tls');
        $config['username'] = $senderEmail;
        $config['password'] = $password;
        $config['name'] = $emailRecord?->user?->name ?? $assignedRecord?->sender_name ?? config('mail.from.name', 'MDI');

        return $config;
    }
}
