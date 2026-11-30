<?php

namespace App\Http\Controllers;

use App\Models\Fee;
use App\Models\Member;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CashierController extends Controller
{
    /**
     * Pantalla de caja y cobro de cuotas.
     */
    public function index(Request $request): View
    {
        $selectedMember = null;
        $search = $request->input('search');

        if ($search) {
            $selectedMember = Member::with(['membershipPlan', 'fees' => function ($q) {
                $q->orderBy('period');
            }])
                ->where('member_number', 'ilike', trim($search))
                ->orWhere('dni', trim($search))
                ->orWhere('email', 'ilike', trim($search))
                ->first();
        }

        // Historial de pagos recientes de la caja
        $recentPayments = Payment::with(['member', 'cashier'])
            ->whereDate('payment_date', Carbon::today())
            ->latest()
            ->take(10)
            ->get();

        $todayTotal = Payment::whereDate('payment_date', Carbon::today())->sum('amount');

        return view('cashier.index', compact('selectedMember', 'search', 'recentPayments', 'todayTotal'));
    }

    /**
     * Procesa y asienta el pago de una cuota en mostrador.
     */
    public function processPayment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'fee_id' => ['nullable', 'exists:fees,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_method' => ['required', 'string', 'in:cash,transfer,card,qr'],
            'reference_code' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        $payment = DB::transaction(function () use ($validated) {
            $member = Member::findOrFail($validated['member_id']);
            $fee = ! empty($validated['fee_id']) ? Fee::find($validated['fee_id']) : null;
            $amount = (float) $validated['amount'];

            // Generar número correlativo de recibo
            $lastReceipt = Payment::max('id') ?? 100;
            $receiptNumber = 'REC-'.Carbon::now()->format('Y').'-'.str_pad($lastReceipt + 1, 5, '0', STR_PAD_LEFT);

            $payment = Payment::create([
                'receipt_number' => $receiptNumber,
                'member_id' => $member->id,
                'fee_id' => $fee?->id,
                'user_id' => Auth::id(),
                'amount' => $amount,
                'payment_method' => $validated['payment_method'],
                'payment_date' => Carbon::today(),
                'reference_code' => $validated['reference_code'],
                'notes' => $validated['notes'],
            ]);

            // Si se pagó una cuota específica, actualizarla
            if ($fee) {
                $newPaid = $fee->paid_amount + $amount;
                $fee->paid_amount = $newPaid;

                if ($newPaid >= $fee->totalAmount()) {
                    $fee->status = 'paid';
                    $fee->paid_at = Carbon::now();
                } else {
                    $fee->status = 'partial';
                }
                $fee->save();
            }

            // Si el socio ya no tiene deudas pendientes y estaba en mora, reactivarlo
            if ($member->pendingBalance() <= 0 && $member->status === 'in_arrears') {
                $member->update(['status' => 'active']);
            }

            return $payment;
        });

        return redirect()->route('caja.receipt', ['payment' => $payment, 'autoprint' => $request->has('autoprint_ticket') ? 1 : null])
            ->with('success', "¡Pago asentado correctamente! Recibo {$payment->receipt_number} generado.");
    }

    /**
     * Comprobante oficial de pago digital / imprimible (A4).
     */
    public function receipt(Payment $payment): View
    {
        $payment->load(['member.membershipPlan', 'fee', 'cashier']);

        return view('cashier.receipt', compact('payment'));
    }

    /**
     * Ticket térmico de 80mm para punto de venta (POS).
     */
    public function ticket(Payment $payment): View
    {
        $payment->load(['member.membershipPlan', 'fee', 'cashier']);

        return view('cashier.ticket', compact('payment'));
    }
}
