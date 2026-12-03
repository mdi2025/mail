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
        Schema::table('company_email_user', function (Blueprint $table) {
            $table->foreign(['company_email_id'])->references(['id'])->on('company_emails')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['user_id'])->references(['id'])->on('users')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_email_user', function (Blueprint $table) {
            $table->dropForeign('company_email_user_company_email_id_foreign');
            $table->dropForeign('company_email_user_user_id_foreign');
        });
    }
};
