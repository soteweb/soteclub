<?php

namespace App\Http\Controllers;

use App\Models\Fee;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeeController extends Controller
{
    /**
     * Listado y control de cuotas.
     */
    public function index(Request $request): View
    {
        $currentPeriod = Carbon::now()->format('Y-m');
        $selectedPeriod = $request->input('period', $currentPeriod);

        $query = Fee::with('member.membershipPlan');

        if ($selectedPeriod && $selectedPeriod !== 'all') {
            $query->where('period', $selectedPeriod);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->input('search')) {
            $query->whereHas('member', function ($q) use ($search) {
                $q->where('first_name', 'ilike', "%{$search}%")
                    ->orWhere('last_name', 'ilike', "%{$search}%")
                    ->orWhere('dni', 'like', "%{$search}%")
                    ->orWhere('member_number', 'ilike', "%{$search}%");
            });
        }

        $fees = $query->latest('due_date_1')->paginate(15)->withQueryString();

        // Resumen financiero del período
        $periodTotal = (clone $query)->sum('base_amount') + (clone $query)->sum('penalty_amount');
        $periodPaid = (clone $query)->sum('paid_amount');
        $periodPending = max(0, $periodTotal - $periodPaid);

        // Lista de períodos disponibles
        $periods = Fee::select('period')->distinct()->orderByDesc('period')->pluck('period');
        if (! $periods->contains($currentPeriod)) {
            $periods->prepend($currentPeriod);
        }

        return view('fees.index', compact(
            'fees',
            'periods',
            'selectedPeriod',
            'periodTotal',
            'periodPaid',
            'periodPending'
        ));
    }

    /**
     * Emisión masiva de cuotas para el mes seleccionado a todos los socios activos.
     */
    public function generateMonthlyFees(Request $request): RedirectResponse
    {
        $request->validate([
            'period' => ['required', 'string', 'regex:/^\d{4}-\d{2}$/'],
            'due_date_1' => ['required', 'date'],
            'due_date_2' => ['required', 'date', 'after_or_equal:due_date_1'],
        ]);

        $period = $request->input('period');
        $dueDate1 = Carbon::parse($request->input('due_date_1'));
        $dueDate2 = Carbon::parse($request->input('due_date_2'));

        // Obtener todos los socios activos o en mora
        $members = Member::with('membershipPlan')
            ->whereIn('status', ['active', 'in_arrears'])
            ->get();

        $generatedCount = 0;
        $skippedCount = 0;

        foreach ($members as $member) {
            // Verificar si ya existe cuota para este período
            $exists = Fee::where('member_id', $member->id)
                ->where('period', $period)
                ->exists();

            if ($exists) {
                $skippedCount++;

                continue;
            }

            $monthlyFee = $member->membershipPlan->monthly_fee ?? 0;

            Fee::create([
                'member_id' => $member->id,
                'period' => $period,
                'description' => "Cuota Social {$member->membershipPlan->name} - Período {$period}",
                'base_amount' => $monthlyFee,
                'penalty_amount' => 0,
                'paid_amount' => $monthlyFee == 0 ? 0 : 0,
                'due_date_1' => $dueDate1,
                'due_date_2' => $dueDate2,
                'status' => $monthlyFee == 0 ? 'paid' : 'pending',
                'paid_at' => $monthlyFee == 0 ? Carbon::now() : null,
            ]);

            $generatedCount++;
        }

        return redirect()->route('cuotas.index', ['period' => $period])
            ->with('success', "Proceso completado: Se generaron {$generatedCount} cuotas para el período {$period}. ({$skippedCount} ya existían).");
    }

    /**
     * Aplica recargos por mora automáticos a todas las cuotas vencidas.
     */
    public function applyPenalties(Request $request): RedirectResponse
    {
        $today = Carbon::today();
        $overdueFees = Fee::whereIn('status', ['pending', 'overdue', 'partial'])
            ->where('due_date_1', '<', $today)
            ->get();

        $updatedCount = 0;
        foreach ($overdueFees as $fee) {
            $fee->checkAndApplyPenalty(0.10); // 10% de recargo por mora
            $fee->member->update(['status' => 'in_arrears']);
            $updatedCount++;
        }

        return redirect()->route('cuotas.index')
            ->with('success', "Se actualizaron {$updatedCount} cuotas vencidas con recargo por mora del 10%.");
    }
}
