<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mail_host', function (Blueprint $table) {
            $table->integer('id');
            $table->string('domain_name', 100)->nullable();
            $table->string('smtp_host', 150)->nullable();
            $table->integer('smtp_port');
            $table->string('smtp_encryption', 10)->nullable();
            $table->string('imap_host', 150)->nullable();
            $table->integer('imap_port');
            $table->string('imap_encryption', 10)->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mail_host');
    }
};
