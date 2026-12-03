<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'username', 'password', 'is_deleted', 'email_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'username',
        'password',
        'is_deleted',
        'email_id',
    ];

    /**
     * Accessor: Resolves the user email address from the connected emails record (email_id).
     */
    public function getEmailAttribute(): ?string
    {
        return $this->emailAccount?->email;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function assignedEmails(): HasMany
    {
        return $this->hasMany(AssignedEmail::class);
    }

    /**
     * The corporate email configuration assigned to this user (stored in users.email_id).
     */
    public function emailAccount(): BelongsTo
    {
        return $this->belongsTo(Email::class, 'email_id');
    }

    public function emails(): HasMany
    {
        return $this->hasMany(Email::class, 'id', 'email_id');
    }

    public function companyEmails(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(CompanyEmail::class, 'company_email_user')
            ->withPivot('is_default')
            ->withTimestamps();
    }
}
