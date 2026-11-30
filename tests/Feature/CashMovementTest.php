<?php

namespace Tests\Feature;

use App\Models\CashMovement;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CashMovementTest extends TestCase
{
    use DatabaseTransactions;

    protected User $cashierUser;

    protected User $memberUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->cashierUser = User::where('role', 'cashier')->first();
        $this->memberUser = User::where('role', 'member')->first();
    }

    public function test_cashier_can_view_cash_movements_page_and_balance(): void
    {
        $this->actingAs($this->cashierUser);

        $response = $this->get(route('caja.movements.index'));

        $response->assertStatus(200);
        $response->assertSee('Tesorería');
        $response->assertSee('Libro Diario de Caja');
        $response->assertSee('Ingresos Totales');
        $response->assertSee('Egresos / Gastos');
        $response->assertSee('Cierre Caja Hoy');
    }

    public function test_can_record_service_expense(): void
    {
        $this->actingAs($this->cashierUser);

        $response = $this->post(route('caja.movements.store'), [
            'movement_type' => 'expense',
            'category' => 'servicios_luz',
            'concept' => 'Pago de factura eléctrica ANDE sede central',
            'amount' => 450000,
            'payment_method' => 'transfer',
            'voucher_number' => 'FAC-001-998822',
            'movement_date' => Carbon::today()->toDateString(),
            'notes' => 'Comprobante de débito bancario adjunto',
        ]);

        $response->assertRedirect(route('caja.movements.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('cash_movements', [
            'movement_type' => 'expense',
            'category' => 'servicios_luz',
            'concept' => 'Pago de factura eléctrica ANDE sede central',
            'amount' => 450000,
            'payment_method' => 'transfer',
            'voucher_number' => 'FAC-001-998822',
            'user_id' => $this->cashierUser->id,
        ]);
    }

    public function test_can_record_other_income_such_as_tickets_or_buffet(): void
    {
        $this->actingAs($this->cashierUser);

        $response = $this->post(route('caja.movements.store'), [
            'movement_type' => 'income',
            'category' => 'entradas',
            'concept' => 'Venta de 50 entradas para Torneo Nocturno de Pádel',
            'amount' => 500000,
            'payment_method' => 'cash',
            'voucher_number' => 'REC-ENT-0012',
            'movement_date' => Carbon::today()->toDateString(),
            'notes' => 'Recaudación de boletería en puerta',
        ]);

        $response->assertRedirect(route('caja.movements.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('cash_movements', [
            'movement_type' => 'income',
            'category' => 'entradas',
            'concept' => 'Venta de 50 entradas para Torneo Nocturno de Pádel',
            'amount' => 500000,
            'payment_method' => 'cash',
        ]);
    }

    public function test_expense_requires_valid_data(): void
    {
        $this->actingAs($this->cashierUser);

        $response = $this->post(route('caja.movements.store'), [
            'movement_type' => 'invalid_type',
            'category' => '',
            'concept' => '',
            'amount' => -100,
        ]);

        $response->assertSessionHasErrors(['movement_type', 'category', 'concept', 'amount', 'payment_method', 'movement_date']);
    }

    public function test_can_delete_cash_movement(): void
    {
        $this->actingAs($this->cashierUser);

        $movement = CashMovement::create([
            'movement_type' => 'expense',
            'category' => 'limpieza',
            'concept' => 'Compra de lavandina y bolsas de consorcio',
            'amount' => 85000,
            'payment_method' => 'cash',
            'movement_date' => Carbon::today(),
            'user_id' => $this->cashierUser->id,
        ]);

        $response = $this->delete(route('caja.movements.destroy', $movement));

        $response->assertRedirect(route('caja.movements.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('cash_movements', [
            'id' => $movement->id,
        ]);
    }

    public function test_member_cannot_access_treasury_movements(): void
    {
        $this->actingAs($this->memberUser);

        // Intento de acceso como socio
        $response = $this->get(route('caja.movements.index'));

        // Redirigido a su carnet por el middleware staff
        $response->assertRedirect(route('socio.carnet'));
    }

    public function test_can_render_80mm_thermal_ticket_for_cash_movement(): void
    {
        $this->actingAs($this->cashierUser);

        $movement = CashMovement::create([
            'movement_type' => 'expense',
            'category' => 'servicios_basicos',
            'concept' => 'Pago de factura ANDE Sede Principal',
            'amount' => 640000,
            'payment_method' => 'transfer',
            'voucher_number' => 'ANDE-2026-99',
            'movement_date' => Carbon::today(),
            'user_id' => $this->cashierUser->id,
        ]);

        $response = $this->get(route('caja.movements.ticket', $movement));

        $response->assertStatus(200);
        $response->assertSee('COMPROBANTE DE EGRESO');
        $response->assertSee('ANDE-2026-99');
        $response->assertSee('640.000');
    }
}
