<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssignedEmail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'email',
        'sender_name',
        'mail_host_id',
        'password',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function mailHost(): BelongsTo
    {
        return $this->belongsTo(MailHost::class, 'mail_host_id');
    }
}
