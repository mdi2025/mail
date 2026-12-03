<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mail extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'imap_uid',
        'parent_id',
        'thread_id',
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

    public function parent()
    {
        return $this->belongsTo(Mail::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(Mail::class, 'parent_id');
    }

    public function threadMails()
    {
        return $this->hasMany(Mail::class, 'thread_id', 'thread_id');
    }
}
