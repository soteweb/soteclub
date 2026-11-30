<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fee extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'period',
        'description',
        'base_amount',
        'penalty_amount',
        'paid_amount',
        'due_date_1',
        'due_date_2',
        'status',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'base_amount' => 'decimal:2',
            'penalty_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'due_date_1' => 'date',
            'due_date_2' => 'date',
            'paid_at' => 'datetime',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function totalAmount(): float
    {
        return (float) ($this->base_amount + $this->penalty_amount);
    }

    public function remainingBalance(): float
    {
        return (float) max(0, $this->totalAmount() - $this->paid_amount);
    }

    public function checkAndApplyPenalty(float $penaltyRate = 0.10): void
    {
        if ($this->status !== 'paid' && Carbon::today()->gt($this->due_date_1)) {
            if ($this->penalty_amount <= 0) {
                $this->penalty_amount = round($this->base_amount * $penaltyRate, 2);
            }
            if ($this->status === 'pending') {
                $this->status = 'overdue';
            }
            $this->save();
        }
    }
}
