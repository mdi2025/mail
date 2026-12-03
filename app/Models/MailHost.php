<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MailHost extends Model
{
    use HasFactory;

    protected $table = 'mail_host';

    public $timestamps = false;

    protected $fillable = [
        'id',
        'domain_name',
        'smtp_host',
        'smtp_port',
        'smtp_encryption',
        'imap_host',
        'imap_port',
        'imap_encryption',
    ];

    protected static function booted()
    {
        static::creating(function ($host) {
            if (empty($host->id)) {
                $maxId = static::max('id') ?? 0;
                $host->id = $maxId + 1;
            }
        });
    }

    /**
     * Get all mail hosts from the database.
     */
    public static function getAllHosts()
    {
        try {
            return static::orderBy('id')->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }
}
