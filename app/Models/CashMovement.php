<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'movement_type',
        'category',
        'concept',
        'amount',
        'payment_method',
        'voucher_number',
        'movement_date',
        'user_id',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'movement_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeIncome(Builder $query): Builder
    {
        return $query->where('movement_type', 'income');
    }

    public function scopeExpense(Builder $query): Builder
    {
        return $query->where('movement_type', 'expense');
    }

    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('movement_date', Carbon::today());
    }

    public function scopeForPeriod(Builder $query, ?string $from = null, ?string $to = null): Builder
    {
        if ($from && $to) {
            return $query->whereBetween('movement_date', [$from, $to]);
        }

        if ($from) {
            return $query->where('movement_date', '>=', $from);
        }

        if ($to) {
            return $query->where('movement_date', '<=', $to);
        }

        return $query;
    }

    public function isIncome(): bool
    {
        return $this->movement_type === 'income';
    }

    public function isExpense(): bool
    {
        return $this->movement_type === 'expense';
    }

    /**
     * Categorías predefinidas comunes para clubes deportivos y sociales
     *
     * @return array<string, array<string, string>>
     */
    public static function categories(): array
    {
        return [
            'income' => [
                'entradas' => 'Venta de Entradas / Tickets a Eventos',
                'buffet' => 'Cantina / Buffet / Concesiones',
                'torneos' => 'Inscripciones a Torneos y Competencias',
                'alquiler_materiales' => 'Alquiler de Materiales y Elementos',
                'indumentaria' => 'Venta de Indumentaria y Merchandising',
                'patrocinios' => 'Publicidad y Patrocinios',
                'otros_ingresos' => 'Otros Ingresos Varios',
            ],
            'expense' => [
                'servicios_luz' => 'Servicio Eléctrico (Luz / Energía)',
                'servicios_agua' => 'Servicio de Agua / Aysa',
                'servicios_gas' => 'Servicio de Gas',
                'servicios_internet' => 'Internet / Comunicaciones',
                'mantenimiento_piletas' => 'Químicos y Mantenimiento Piletas',
                'mantenimiento_canchas' => 'Mantenimiento Canchas / Instalaciones',
                'limpieza' => 'Artículos de Limpieza e Higiene',
                'honorarios_profesores' => 'Honorarios Profesores y Arbitrajes',
                'seguridad' => 'Seguridad y Guardavidas',
                'proveedores' => 'Proveedores Generales',
                'otros_gastos' => 'Otros Gastos Varios',
            ],
        ];
    }
}
