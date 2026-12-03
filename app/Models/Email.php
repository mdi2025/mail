<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Email extends Model
{
    use HasFactory;

    protected $table = 'emails';

    protected $fillable = [
        'email',
        'password',
        'smtp_host',
        'smtp_port',
        'smtp_encryption',
        'imap_host',
        'imap_port',
        'imap_encryption',
        'is_default',
        'is_active',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'smtp_port' => 'integer',
        'imap_port' => 'integer',
    ];

    /**
     * The user connected to this email (via users.email_id).
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'email_id');
    }

    /**
     * The users connected to this email (via users.email_id).
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'email_id');
    }

    /**
     * Optional relation to MailHost (for backward compatibility if mail_host_id exists).
     */
    public function mailHost(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(MailHost::class, 'mail_host_id');
    }
}
