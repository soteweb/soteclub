<?php

namespace App\Http\Controllers;

use App\Models\DailyPass;
use App\Models\Facility;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DailyPassController extends Controller
{
    /**
     * Listado y emisión de pases diarios e invitados.
     */
    public function index(Request $request): View
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $query = DailyPass::with(['member.membershipPlan', 'facility', 'creator']);

        if ($date = $request->input('date')) {
            $query->whereDate('pass_date', $date);
        } else {
            $query->whereBetween('pass_date', [$startOfMonth, $endOfMonth]);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('guest_name', 'ilike', "%{$search}%")
                    ->orWhere('guest_dni', 'like', "%{$search}%")
                    ->orWhereHas('member', function ($mq) use ($search) {
                        $mq->where('first_name', 'ilike', "%{$search}%")
                            ->orWhere('last_name', 'ilike', "%{$search}%")
                            ->orWhere('member_number', 'ilike', "%{$search}%");
                    });
            });
        }

        $dailyPasses = $query->latest('pass_date')->paginate(15)->withQueryString();

        // Métricas
        $monthPassesCount = DailyPass::whereBetween('pass_date', [$startOfMonth, $endOfMonth])->count();
        $monthFreePasses = DailyPass::whereBetween('pass_date', [$startOfMonth, $endOfMonth])->where('payment_method', 'free_quota')->count();
        $monthPaidAmount = DailyPass::whereBetween('pass_date', [$startOfMonth, $endOfMonth])->sum('fee_amount');

        $activeMembers = Member::with('membershipPlan')->where('status', 'active')->orderBy('first_name')->get();
        $facilities = Facility::where('is_active', true)->orderBy('name')->get();

        return view('guests.index', compact(
            'dailyPasses',
            'monthPassesCount',
            'monthFreePasses',
            'monthPaidAmount',
            'activeMembers',
            'facilities'
        ));
    }

    /**
     * Emite un nuevo pase diario / invitación.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'guest_name' => ['required', 'string', 'max:150'],
            'guest_dni' => ['required', 'string', 'max:30'],
            'guest_phone' => ['nullable', 'string', 'max:50'],
            'facility_id' => ['nullable', 'exists:facilities,id'],
            'pass_date' => ['required', 'date'],
            'payment_method' => ['required', 'string', 'in:free_quota,cash,transfer,card,qr'],
            'fee_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $member = Member::findOrFail($validated['member_id']);

        // Regla: El socio debe estar al día para poder invitar
        if (! $member->isUpToDate()) {
            return back()->withInput()->with('error', "No es posible emitir la invitación: El socio {$member->fullName} tiene cuotas en mora.");
        }

        $paymentMethod = $validated['payment_method'];
        $feeAmount = (float) ($validated['fee_amount'] ?? 0);

        // Si selecciona cupo gratuito, verificar que le queden invitaciones en el mes
        if ($paymentMethod === 'free_quota') {
            if ($member->remainingGuestQuotaThisMonth() <= 0) {
                return back()->withInput()->with('error', "El socio {$member->fullName} ha agotado su cupo mensual de invitaciones gratuitas ({$member->membershipPlan->guest_free_quota} máx). Debe abonar el arancel diario.");
            }
            $feeAmount = 0;
        } else {
            // Arancel estándar si no se especificó monto
            if ($feeAmount <= 0) {
                $feeAmount = 35000; // Arancel base de pase diario
            }
        }

        DailyPass::create([
            'member_id' => $member->id,
            'guest_name' => $validated['guest_name'],
            'guest_dni' => $validated['guest_dni'],
            'guest_phone' => $validated['guest_phone'],
            'facility_id' => $validated['facility_id'],
            'pass_date' => $validated['pass_date'],
            'fee_amount' => $feeAmount,
            'payment_method' => $paymentMethod,
            'status' => 'issued',
            'created_by_user_id' => Auth::id(),
            'notes' => $validated['notes'],
        ]);

        $tipo = $paymentMethod === 'free_quota' ? 'gratuito (con cargo a cupo mensual)' : 'con cobro de pase diario';

        return redirect()->route('invitados.index')
            ->with('success', "¡Pase diario emitido exitosamente para {$validated['guest_name']} {$tipo} patrocinado por {$member->fullName}!");
    }

    /**
     * Registra el ingreso del invitado en portería.
     */
    public function checkIn(DailyPass $dailyPass): RedirectResponse
    {
        if ($dailyPass->isUsed()) {
            return back()->with('error', 'Este pase ya fue utilizado previamente.');
        }

        $dailyPass->markAsUsed();

        return back()->with('success', "¡Ingreso registrado para el invitado {$dailyPass->guest_name}!");
    }
}
