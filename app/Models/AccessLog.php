<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccessLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'family_member_id',
        'facility_id',
        'user_id',
        'access_granted',
        'rejection_reason',
        'scanned_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'access_granted' => 'boolean',
            'scanned_at' => 'datetime',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function familyMember(): BelongsTo
    {
        return $this->belongsTo(FamilyMember::class);
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function gatekeeper(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
