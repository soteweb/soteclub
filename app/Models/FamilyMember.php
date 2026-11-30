<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FamilyMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'first_name',
        'last_name',
        'dni',
        'relationship',
        'birth_date',
        'medical_certificate_expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'medical_certificate_expires_at' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function hasValidMedicalCertificate(): bool
    {
        if (! $this->medical_certificate_expires_at) {
            return false;
        }

        return $this->medical_certificate_expires_at->isFuture() || $this->medical_certificate_expires_at->isToday();
    }
}
