<?php

namespace Tests\Feature;

use App\Models\Fee;
use App\Models\Member;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class FeeAndPaymentTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);
    }

    public function test_can_view_fees_index(): void
    {
        $response = $this->get(route('cuotas.index'));

        $response->assertStatus(200);
        $response->assertSee('Emisión y Control de Cuotas Sociales');
    }

    public function test_can_generate_monthly_fees_massively(): void
    {
        $targetPeriod = '2027-01';

        $response = $this->post(route('cuotas.generate'), [
            'period' => $targetPeriod,
            'due_date_1' => '2027-01-10',
            'due_date_2' => '2027-01-20',
        ]);

        $this->assertDatabaseHas('fees', [
            'period' => $targetPeriod,
        ]);

        $response->assertRedirect(route('cuotas.index', ['period' => $targetPeriod]));
    }

    public function test_can_apply_penalties_to_overdue_fees(): void
    {
        // Crear una cuota vencida sin recargo
        $member = Member::where('status', 'active')->first();
        $fee = Fee::create([
            'member_id' => $member->id,
            'period' => '2025-10',
            'description' => 'Cuota social vieja',
            'base_amount' => 100000,
            'penalty_amount' => 0,
            'paid_amount' => 0,
            'due_date_1' => Carbon::today()->subMonths(1),
            'due_date_2' => Carbon::today()->subWeeks(2),
            'status' => 'pending',
        ]);

        $response = $this->post(route('cuotas.penalties'));

        $fee->refresh();
        $this->assertGreaterThan(0, $fee->penalty_amount);
        $this->assertEquals('overdue', $fee->status);
        $this->assertEquals('in_arrears', $member->fresh()->status);
    }

    public function test_can_process_payment_in_cashier_and_generate_receipt(): void
    {
        $member = Member::where('status', 'in_arrears')->first();
        $fee = $member->fees()->whereIn('status', ['pending', 'overdue'])->first();

        $this->assertNotNull($fee);
        $balanceToPay = $fee->remainingBalance();

        $response = $this->post(route('caja.pay'), [
            'member_id' => $member->id,
            'fee_id' => $fee->id,
            'amount' => $balanceToPay,
            'payment_method' => 'cash',
            'reference_code' => 'TEST-CASH-01',
            'notes' => 'Pago de prueba en ventanilla',
        ]);

        // Verificar que el pago fue asentado
        $this->assertDatabaseHas('payments', [
            'member_id' => $member->id,
            'fee_id' => $fee->id,
            'amount' => $balanceToPay,
            'payment_method' => 'cash',
        ]);

        $fee->refresh();
        $this->assertEquals('paid', $fee->status);

        $payment = Payment::where('member_id', $member->id)->latest()->first();
        $response->assertRedirect(route('caja.receipt', $payment));

        // Verificar que la vista de recibo renderiza con el número oficial
        $receiptView = $this->get(route('caja.receipt', $payment));
        $receiptView->assertStatus(200);
        $receiptView->assertSee($payment->receipt_number);
        $receiptView->assertSee('Imprimir Ticket (80mm)');

        // Verificar que el ticket térmico de 80mm renderiza correctamente
        $ticketView = $this->get(route('caja.receipt.ticket', $payment));
        $ticketView->assertStatus(200);
        $ticketView->assertSee($payment->receipt_number);
        $ticketView->assertSee('TICKET N°');
        $ticketView->assertSee('TOTAL PAGADO');
    }
}
