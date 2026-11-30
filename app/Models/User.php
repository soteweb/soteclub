<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'avatar_url',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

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

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'master']);
    }

    public function isCashier(): bool
    {
        return in_array($this->role, ['cashier', 'admin', 'master']);
    }

    public function isGatekeeper(): bool
    {
        return in_array($this->role, ['gatekeeper', 'admin', 'master']);
    }

    public function isMember(): bool
    {
        return $this->role === 'member';
    }

    public function canAccessAdmin(): bool
    {
        return in_array($this->role, ['admin', 'master', 'cashier', 'gatekeeper']);
    }

    public function member(): HasOne
    {
        return $this->hasOne(Member::class);
    }
}
