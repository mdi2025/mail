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
        Schema::create('mails', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('imap_uid')->nullable()->index();
            $table->unsignedBigInteger('parent_id')->nullable()->index('mails_parent_id_foreign');
            $table->unsignedBigInteger('thread_id')->nullable()->index();
            $table->string('sender_email');
            $table->string('sender_name')->nullable();
            $table->string('receiver_email');
            $table->string('receiver_name')->nullable();
            $table->string('subject')->nullable();
            $table->longText('body')->nullable();
            $table->json('attachments')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->boolean('is_read')->default(false);
            $table->boolean('is_starred')->default(false);
            $table->boolean('is_draft')->default(false);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mails');
    }
};
