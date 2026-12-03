<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CompanyEmail extends Model
{
    use HasFactory;

    protected $table = 'company_emails';

    protected $fillable = [
        'email',
        'sender_name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Users assigned to this company email address.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'company_email_user')
                    ->withPivot('is_default')
                    ->withTimestamps();
    }
}
