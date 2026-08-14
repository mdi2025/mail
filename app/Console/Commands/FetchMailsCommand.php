<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('mail:fetch')]
#[Description('Fetch new emails from IMAP and save to database')]
class FetchMailsCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting mail sync...');
        try {
            app(\App\Http\Controllers\Api\MailController::class)->syncGmail();
            $this->info('Mail sync completed successfully.');
        } catch (\Exception $e) {
            $this->error('Failed to sync emails: ' . $e->getMessage());
        }
    }
}
