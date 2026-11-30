<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use App\Models\Booking;
use App\Models\Fee;
use App\Models\Member;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClubController extends Controller
{
    /**
     * Dashboard general con métricas ejecutivas del club.
     */
    public function dashboard(): View|RedirectResponse
    {
        if (auth()->user()->isMember()) {
            return redirect()->route('socio.carnet');
        }

        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // Métricas de Socios
        $totalMembers = Member::count();
        $activeMembers = Member::where('status', 'active')->count();
        $arrearsMembers = Member::where('status', 'in_arrears')->count();
        $suspendedMembers = Member::where('status', 'suspended')->count();

        // Métricas Financieras del Mes
        $monthlyCollections = Payment::whereBetween('payment_date', [$startOfMonth, $endOfMonth])->sum('amount');
        $todayCollections = Payment::whereDate('payment_date', $today)->sum('amount');

        $pendingFeesCount = Fee::whereIn('status', ['pending', 'overdue', 'partial'])->count();
        $pendingFeesAmount = Fee::whereIn('status', ['pending', 'overdue', 'partial'])
            ->selectRaw('SUM((base_amount + penalty_amount) - paid_amount) as total')
            ->value('total') ?? 0;

        // Métricas de Operaciones
        $activeBookingsToday = Booking::whereDate('start_time', $today)
            ->whereIn('status', ['confirmed', 'pending'])
            ->count();

        $accessesToday = AccessLog::whereDate('scanned_at', $today)->count();
        $grantedToday = AccessLog::whereDate('scanned_at', $today)->where('access_granted', true)->count();
        $rejectedToday = AccessLog::whereDate('scanned_at', $today)->where('access_granted', false)->count();

        // Últimos pagos registrados
        $recentPayments = Payment::with(['member', 'cashier'])
            ->latest()
            ->take(5)
            ->get();

        // Próximas reservas
        $upcomingBookings = Booking::with(['facility', 'member'])
            ->where('start_time', '>=', Carbon::now())
            ->whereIn('status', ['confirmed', 'pending'])
            ->orderBy('start_time')
            ->take(5)
            ->get();

        // Últimos accesos en portería
        $recentAccesses = AccessLog::with(['member', 'facility', 'gatekeeper'])
            ->latest('scanned_at')
            ->take(6)
            ->get();

        return view('dashboard', compact(
            'totalMembers',
            'activeMembers',
            'arrearsMembers',
            'suspendedMembers',
            'monthlyCollections',
            'todayCollections',
            'pendingFeesCount',
            'pendingFeesAmount',
            'activeBookingsToday',
            'accessesToday',
            'grantedToday',
            'rejectedToday',
            'recentPayments',
            'upcomingBookings',
            'recentAccesses'
        ));
    }
}
