<?php

namespace Database\Seeders;

use App\Models\MailHost;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MailHostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonFile = database_path('data/mail_hosts.json');
        if (!file_exists($jsonFile)) {
            return;
        }

        $records = json_decode(file_get_contents($jsonFile), true);
        if (empty($records)) {
            return;
        }

        DB::table('mail_host')->truncate();

        foreach (array_chunk($records, 50) as $chunk) {
            DB::table('mail_host')->insert($chunk);
        }
    }
}
