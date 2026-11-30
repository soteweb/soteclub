<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyPass extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'guest_name',
        'guest_dni',
        'guest_phone',
        'facility_id',
        'pass_date',
        'fee_amount',
        'payment_method',
        'status',
        'created_by_user_id',
        'scanned_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'pass_date' => 'date',
            'fee_amount' => 'decimal:2',
            'scanned_at' => 'datetime',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function isUsed(): bool
    {
        return $this->status === 'used';
    }

    public function markAsUsed(): void
    {
        $this->update([
            'status' => 'used',
            'scanned_at' => Carbon::now(),
        ]);
    }
}
