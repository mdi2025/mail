<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mail extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'imap_uid',
        'sender_email',
        'sender_name',
        'receiver_email',
        'receiver_name',
        'subject',
        'body',
        'attachments',
        'received_at',
        'is_read',
        'is_starred',
        'is_draft',
    ];

    protected $casts = [
        'received_at' => 'datetime',
        'attachments' => 'array',
    ];
}
