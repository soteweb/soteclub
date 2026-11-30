<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'membership_plan_id',
        'member_number',
        'first_name',
        'last_name',
        'dni',
        'birth_date',
        'gender',
        'phone',
        'email',
        'address',
        'status',
        'medical_certificate_expires_at',
        'joined_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'medical_certificate_expires_at' => 'date',
            'joined_at' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function membershipPlan(): BelongsTo
    {
        return $this->belongsTo(MembershipPlan::class);
    }

    public function familyMembers(): HasMany
    {
        return $this->hasMany(FamilyMember::class);
    }

    public function fees(): HasMany
    {
        return $this->hasMany(Fee::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function dailyPasses(): HasMany
    {
        return $this->hasMany(DailyPass::class);
    }

    public function usedGuestQuotaThisMonth(): int
    {
        return $this->dailyPasses()
            ->whereBetween('pass_date', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->where('payment_method', 'free_quota')
            ->count();
    }

    public function remainingGuestQuotaThisMonth(): int
    {
        $quota = $this->membershipPlan->guest_free_quota ?? 2;

        return max(0, $quota - $this->usedGuestQuotaThisMonth());
    }

    public function accessLogs(): HasMany
    {
        return $this->hasMany(AccessLog::class);
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Verifica si el socio no tiene cuotas vencidas y está en estado activo.
     */
    public function isUpToDate(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        return ! $this->fees()
            ->whereIn('status', ['pending', 'overdue', 'partial'])
            ->where('due_date_1', '<', Carbon::today())
            ->exists();
    }

    /**
     * Total de deuda pendiente actual.
     */
    public function pendingBalance(): float
    {
        return (float) $this->fees()
            ->whereIn('status', ['pending', 'overdue', 'partial'])
            ->get()
            ->sum(function (Fee $fee) {
                return ($fee->base_amount + $fee->penalty_amount) - $fee->paid_amount;
            });
    }

    /**
     * Verifica vigencia del certificado médico.
     */
    public function hasValidMedicalCertificate(): bool
    {
        if (! $this->medical_certificate_expires_at) {
            return false;
        }

        return $this->medical_certificate_expires_at->isFuture() || $this->medical_certificate_expires_at->isToday();
    }

    /**
     * Determina si el socio puede ingresar a una instalación específica.
     */
    public function canAccessFacility(Facility $facility): array
    {
        if ($this->status === 'suspended') {
            return ['allowed' => false, 'reason' => 'Socio suspendido disciplinariamente.'];
        }

        if ($this->status === 'inactive') {
            return ['allowed' => false, 'reason' => 'Socio dado de baja o inactivo.'];
        }

        if (! $this->isUpToDate()) {
            return ['allowed' => false, 'reason' => 'Socio en mora con cuotas pendientes de pago.'];
        }

        if ($facility->requires_medical_cert && ! $this->hasValidMedicalCertificate()) {
            return ['allowed' => false, 'reason' => 'Apto médico requerido vencido o no presentado.'];
        }

        return ['allowed' => true, 'reason' => 'Ingreso autorizado.'];
    }
}
