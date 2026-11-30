<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventGuest extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'full_name',
        'dni',
        'phone',
        'status',
        'entered_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'entered_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function markAsEntered(): void
    {
        $this->update([
            'status' => 'entered',
            'entered_at' => Carbon::now(),
        ]);
    }
}
