<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MembershipPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'monthly_fee',
        'description',
        'includes_pool',
        'includes_gym',
        'max_family_members',
        'guest_free_quota',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'monthly_fee' => 'decimal:2',
            'includes_pool' => 'boolean',
            'includes_gym' => 'boolean',
            'max_family_members' => 'integer',
            'guest_free_quota' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }
}
