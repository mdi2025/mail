<?php

namespace App\Console\Commands;

use App\Models\AssignedEmail;
use App\Models\Email;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class SetupGmailUserCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:setup-gmail';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Setup newadmin user and save Gmail server configuration directly in emails table';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Configuring newadmin user and direct email server settings...');

        // 1. User newadmin
        $user = User::where('username', 'newadmin')->first();
        if (!$user) {
            $user = User::where('email', 'mdi2025018@gmail.com')->first();
        }

        if ($user) {
            $user->update([
                'username' => 'newadmin',
                'name' => 'newadmin',
            ]);
            $this->info("User 'newadmin' updated (ID: {$user->id}).");
        } else {
            $user = User::create([
                'name' => 'newadmin',
                'username' => 'newadmin',
                'password' => Hash::make('admin'),
            ]);
            $this->info("User 'newadmin' created (ID: {$user->id}).");
        }

        // 2. Save directly into emails table (no sender mail stored, no user_id in emails, no mail_host table used)
        $email = Email::updateOrCreate(
            ['email' => 'mdi2025018@gmail.com'],
            [
                'password' => 'zjhr wzxm wjlp iqwm',
                'smtp_host' => 'smtp.gmail.com',
                'smtp_port' => 587,
                'smtp_encryption' => 'tls',
                'imap_host' => 'imap.gmail.com',
                'imap_port' => 993,
                'imap_encryption' => 'ssl',
                'is_default' => true,
                'is_active' => true,
            ]
        );

        // Connection is saved on users table via email_id
        if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'email_id')) {
            $user->update(['email_id' => $email->id]);
        }
        $this->info("Emails table record 'mdi2025018@gmail.com' saved directly and connected to newadmin via users.email_id (ID: {$email->id}).");

        // Keep assigned_emails in sync for backward compatibility if table exists
        if (class_exists(AssignedEmail::class)) {
            try {
                AssignedEmail::updateOrCreate(
                    ['email' => 'mdi2025018@gmail.com'],
                    [
                        'user_id' => $user->id,
                        'password' => 'zjhr wzxm wjlp iqwm',
                        'is_default' => true,
                    ]
                );
            } catch (\Throwable $e) {}
        }

        $this->info('Done! Settings saved directly to emails table.');
        return 0;
    }
}
