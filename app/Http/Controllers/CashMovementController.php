<?php

namespace App\Http\Controllers;

use App\Models\CashMovement;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CashMovementController extends Controller
{
    /**
     * Listado general de tesorería, balance de caja, otros ingresos y egresos.
     */
    public function index(Request $request): View
    {
        $type = $request->input('type');
        $category = $request->input('category');
        $search = $request->input('search');

        // Por defecto, muestra el mes actual
        $dateFrom = $request->input('from', Carbon::now()->startOfMonth()->toDateString());
        $dateTo = $request->input('to', Carbon::now()->endOfMonth()->toDateString());

        // Consulta de Movimientos Varios (Ingresos y Gastos)
        $query = CashMovement::with('user')
            ->forPeriod($dateFrom, $dateTo)
            ->latest('movement_date')
            ->latest('id');

        if ($type && in_array($type, ['income', 'expense'])) {
            $query->where('movement_type', $type);
        }

        if ($category) {
            $query->where('category', $category);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('concept', 'ilike', "%{$search}%")
                    ->orWhere('voucher_number', 'ilike', "%{$search}%")
                    ->orWhere('notes', 'ilike', "%{$search}%");
            });
        }

        $movements = $query->paginate(20)->withQueryString();

        // 1. Métricas Consolidadas del Período Seleccionado
        $periodFeeIncome = (float) Payment::whereBetween('payment_date', [$dateFrom, $dateTo])->sum('amount');
        $periodOtherIncome = (float) CashMovement::income()->whereBetween('movement_date', [$dateFrom, $dateTo])->sum('amount');
        $periodTotalIncome = $periodFeeIncome + $periodOtherIncome;
        $periodExpenses = (float) CashMovement::expense()->whereBetween('movement_date', [$dateFrom, $dateTo])->sum('amount');
        $periodNetBalance = $periodTotalIncome - $periodExpenses;

        // 2. Métricas del Día de Hoy (Cierre de Caja Diario)
        $todayFeeIncome = (float) Payment::whereDate('payment_date', Carbon::today())->sum('amount');
        $todayOtherIncome = (float) CashMovement::income()->today()->sum('amount');
        $todayTotalIncome = $todayFeeIncome + $todayOtherIncome;
        $todayExpenses = (float) CashMovement::expense()->today()->sum('amount');
        $todayNetBalance = $todayTotalIncome - $todayExpenses;

        $categories = CashMovement::categories();

        return view('cashier.movements', compact(
            'movements',
            'type',
            'category',
            'search',
            'dateFrom',
            'dateTo',
            'periodFeeIncome',
            'periodOtherIncome',
            'periodTotalIncome',
            'periodExpenses',
            'periodNetBalance',
            'todayFeeIncome',
            'todayOtherIncome',
            'todayTotalIncome',
            'todayExpenses',
            'todayNetBalance',
            'categories'
        ));
    }

    /**
     * Asienta un nuevo ingreso extra o egreso en el libro diario de caja.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'movement_type' => ['required', 'string', 'in:income,expense'],
            'category' => ['required', 'string', 'max:60'],
            'concept' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'string', 'in:cash,transfer,card,qr'],
            'voucher_number' => ['nullable', 'string', 'max:100'],
            'movement_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        CashMovement::create([
            'movement_type' => $validated['movement_type'],
            'category' => $validated['category'],
            'concept' => $validated['concept'],
            'amount' => (float) $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'voucher_number' => $validated['voucher_number'] ?? null,
            'movement_date' => $validated['movement_date'],
            'user_id' => Auth::id(),
            'notes' => $validated['notes'] ?? null,
        ]);

        $tipoTexto = $validated['movement_type'] === 'expense' ? 'Egreso (Gasto)' : 'Ingreso Extra';

        return redirect()->route('caja.movements.index')
            ->with('success', "{$tipoTexto} asentado correctamente en tesorería.");
    }

    /**
     * Anula un asiento contable de caja.
     */
    public function destroy(CashMovement $cashMovement): RedirectResponse
    {
        $cashMovement->delete();

        return redirect()->route('caja.movements.index')
            ->with('success', 'El movimiento fue anulado y eliminado del balance de caja.');
    }

    /**
     * Ticket térmico de 80mm para comprobante de egreso o ingreso en tesorería.
     */
    public function ticket(CashMovement $cashMovement): View
    {
        $cashMovement->load('user');

        return view('cashier.movement_ticket', compact('cashMovement'));
    }
}
