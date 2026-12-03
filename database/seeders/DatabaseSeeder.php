<?php

namespace Database\Seeders;

use App\Models\Mail;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminEmail = \App\Models\Email::updateOrCreate(['email' => 'admin@nexus.com'], ['is_active' => true]);

        $admin = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin User',
                'email_id' => $adminEmail->id,
                'password' => Hash::make('admin')
            ]
        );

        $newadmin = User::updateOrCreate(
            ['username' => 'newadmin'],
            [
                'name' => 'newadmin',
                'password' => Hash::make('admin')
            ]
        );

        // Setup Gmail Host
        $gmailHost = \App\Models\MailHost::updateOrCreate(
            ['smtp_host' => 'smtp.gmail.com'],
            [
                'domain_name' => 'gmail.com',
                'smtp_port' => 587,
                'smtp_encryption' => 'tls',
                'imap_host' => 'imap.gmail.com',
                'imap_port' => 993,
                'imap_encryption' => 'ssl',
            ]
        );

        // Assign mdi2025018@gmail.com to newadmin
        \App\Models\AssignedEmail::updateOrCreate(
            ['email' => 'mdi2025018@gmail.com'],
            [
                'user_id' => $newadmin->id,
                'sender_name' => 'newadmin',
                'mail_host_id' => $gmailHost->id,
                'is_default' => true,
            ]
        );

        if (class_exists(\App\Models\Email::class)) {
            $gmailEmail = \App\Models\Email::updateOrCreate(
                ['email' => 'mdi2025018@gmail.com'],
                [
                    'smtp_host' => 'smtp.gmail.com',
                    'smtp_port' => 587,
                    'smtp_encryption' => 'tls',
                    'imap_host' => 'imap.gmail.com',
                    'imap_port' => 993,
                    'imap_encryption' => 'ssl',
                    'password' => 'zjhr wzxm wjlp iqwm',
                    'is_default' => true,
                    'is_active' => true,
                ]
            );
            $newadmin->update(['email_id' => $gmailEmail->id]);
        }

        $sarahEmail = \App\Models\Email::updateOrCreate(['email' => 'sarah.jenkins@company.com'], ['is_active' => true]);
        $sarah = User::updateOrCreate(
            ['username' => 'sarah'],
            [
                'name' => 'Sarah Jenkins',
                'email_id' => $sarahEmail->id,
                'password' => Hash::make('password')
            ]
        );

        $alexEmail = \App\Models\Email::updateOrCreate(['email' => 'alex.morgan@techcorp.io'], ['is_active' => true]);
        $alex = User::updateOrCreate(
            ['username' => 'alex'],
            [
                'name' => 'Alex Morgan',
                'email_id' => $alexEmail->id,
                'password' => Hash::make('password')
            ]
        );

        // Clear existing mails to start clean
        Mail::truncate();

        // ----------------------------------------------------
        // Thread 1: Q3 Product Strategy & Roadmap (3 messages in thread)
        // ----------------------------------------------------
        $mail1 = Mail::create([
            'sender_email' => 'sarah.jenkins@company.com',
            'sender_name' => 'Sarah Jenkins',
            'receiver_email' => 'admin@nexus.com',
            'receiver_name' => 'Admin User',
            'subject' => 'Q3 Product Strategy & Roadmap',
            'body' => '<p>Hi Admin,</p><p>Please review the initial draft for the Q3 Product Strategy & Roadmap. We are planning to roll out the new conversation threading view and real-time email sync features next week.</p><p>Best regards,<br>Sarah</p>',
            'received_at' => Carbon::now()->subDays(2),
            'is_read' => true,
            'is_starred' => true,
            'is_draft' => false,
        ]);
        $mail1->update(['thread_id' => $mail1->id]);

        $mail2 = Mail::create([
            'parent_id' => $mail1->id,
            'thread_id' => $mail1->id,
            'sender_email' => 'admin@nexus.com',
            'sender_name' => 'Admin User',
            'receiver_email' => 'sarah.jenkins@company.com',
            'receiver_name' => 'Sarah Jenkins',
            'subject' => 'Re: Q3 Product Strategy & Roadmap',
            'body' => '<p>Hi Sarah,</p><p>The roadmap looks fantastic! The Gmail-style thread view is going to significantly improve user experience. Let\'s proceed with the rollout schedule.</p><p>Thanks,<br>Admin</p>',
            'received_at' => Carbon::now()->subDays(1),
            'is_read' => true,
            'is_starred' => false,
            'is_draft' => false,
        ]);

        $mail3 = Mail::create([
            'parent_id' => $mail2->id,
            'thread_id' => $mail1->id,
            'sender_email' => 'sarah.jenkins@company.com',
            'sender_name' => 'Sarah Jenkins',
            'receiver_email' => 'admin@nexus.com',
            'receiver_name' => 'Admin User',
            'subject' => 'Re: Q3 Product Strategy & Roadmap',
            'body' => '<p>Awesome! All engineering tests have passed cleanly. We are on track for Monday deployment.</p><p>Cheers,<br>Sarah</p>',
            'received_at' => Carbon::now()->subHours(4),
            'is_read' => false,
            'is_starred' => true,
            'is_draft' => false,
        ]);

        // ----------------------------------------------------
        // Thread 2: Server Infrastructure Performance Update
        // ----------------------------------------------------
        $mail4 = Mail::create([
            'sender_email' => 'alex.morgan@techcorp.io',
            'sender_name' => 'Alex Morgan',
            'receiver_email' => 'admin@nexus.com',
            'receiver_name' => 'Admin User',
            'subject' => 'Server Infrastructure Performance Update',
            'body' => '<p>Hello Team,</p><p>Our server load metrics for this week show a 40% improvement in response latency after optimizing database indexes and caching layers.</p><p>Regards,<br>Alex</p>',
            'received_at' => Carbon::now()->subHours(12),
            'is_read' => true,
            'is_starred' => false,
            'is_draft' => false,
        ]);
        $mail4->update(['thread_id' => $mail4->id]);

        $mail5 = Mail::create([
            'parent_id' => $mail4->id,
            'thread_id' => $mail4->id,
            'sender_email' => 'admin@nexus.com',
            'sender_name' => 'Admin User',
            'receiver_email' => 'alex.morgan@techcorp.io',
            'receiver_name' => 'Alex Morgan',
            'subject' => 'Re: Server Infrastructure Performance Update',
            'body' => '<p>Great work Alex! Database performance is rock solid now.</p>',
            'received_at' => Carbon::now()->subHours(2),
            'is_read' => true,
            'is_starred' => false,
            'is_draft' => false,
        ]);

        // ----------------------------------------------------
        // Thread 3: Draft Message
        // ----------------------------------------------------
        $mail6 = Mail::create([
            'sender_email' => 'admin@nexus.com',
            'sender_name' => 'Admin User',
            'receiver_email' => 'client@external.org',
            'receiver_name' => 'External Client',
            'subject' => 'Monthly Progress Report - Draft',
            'body' => '<p>Here is a summary of all key deliverables completed this month...</p>',
            'received_at' => Carbon::now()->subHours(1),
            'is_read' => true,
            'is_starred' => false,
            'is_draft' => true,
        ]);
        $mail6->update(['thread_id' => $mail6->id]);
    }
}
