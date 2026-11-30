<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MemberPortalController extends Controller
{
    /**
     * Resuelve el socio correspondiente al usuario autenticado (o primer socio para testing).
     */
    protected function getAuthenticatedMember(): ?Member
    {
        $user = Auth::user();
        if ($user->member) {
            return $user->member;
        }

        // Si es admin o staff probando el portal, devuelve el socio de demostración
        return Member::with(['membershipPlan', 'familyMembers', 'fees', 'payments', 'bookings'])->first();
    }

    /**
     * Vista de Carnet Digital Interactivo.
     */
    public function carnet(): View
    {
        $member = $this->getAuthenticatedMember();
        $member?->load(['membershipPlan', 'familyMembers']);

        return view('portal.carnet', compact('member'));
    }

    /**
     * Vista de estado de cuenta corriente y cuotas del socio.
     */
    public function cuotas(): View
    {
        $member = $this->getAuthenticatedMember();
        $member?->load([
            'membershipPlan',
            'fees' => fn ($q) => $q->latest('due_date_1'),
            'payments' => fn ($q) => $q->latest(),
        ]);

        return view('portal.cuotas', compact('member'));
    }

    /**
     * Vista de reservas del socio y solicitud de nuevos turnos.
     */
    public function reservas(): View
    {
        $member = $this->getAuthenticatedMember();
        $facilities = Facility::where('is_active', true)->orderBy('name')->get();

        $myBookings = Booking::with('facility')
            ->where('member_id', $member?->id)
            ->latest('start_time')
            ->get();

        return view('portal.reservas', compact('member', 'facilities', 'myBookings'));
    }

    /**
     * Procesa la reserva online realizada por el socio desde su teléfono o portal.
     */
    public function storeReserva(Request $request): RedirectResponse
    {
        $member = $this->getAuthenticatedMember();

        if (! $member) {
            return back()->with('error', 'No se encontró un socio asociado a tu cuenta.');
        }

        $validated = $request->validate([
            'facility_id' => ['required', 'exists:facilities,id'],
            'start_time' => ['required', 'date', 'after:now'],
            'end_time' => ['required', 'date', 'after:start_time'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $facility = Facility::findOrFail($validated['facility_id']);
        $startTime = Carbon::parse($validated['start_time']);
        $endTime = Carbon::parse($validated['end_time']);

        // Validar cuotas al día
        $accessCheck = $member->canAccessFacility($facility);
        if (! $accessCheck['allowed']) {
            return back()->withInput()->with('error', "No puedes reservar: {$accessCheck['reason']}");
        }

        // Validar solapamiento
        if (! $facility->isAvailableBetween($startTime, $endTime)) {
            return back()->withInput()->with('error', "El horario solicitado para '{$facility->name}' ya se encuentra ocupado. Por favor elige otro horario.");
        }

        // Costo
        $cost = 0;
        if ($facility->hourly_rate > 0) {
            $hours = max(1, $startTime->diffInMinutes($endTime) / 60);
            $cost = round($facility->hourly_rate * $hours, 2);
        }

        Booking::create([
            'facility_id' => $facility->id,
            'member_id' => $member->id,
            'user_id' => Auth::id(),
            'start_time' => $startTime,
            'end_time' => $endTime,
            'cost' => $cost,
            'deposit_paid' => 0,
            'status' => 'confirmed',
            'notes' => $validated['notes'] ?? 'Reserva online vía Portal del Socio',
        ]);

        return redirect()->route('socio.reservas')
            ->with('success', "¡Reserva confirmada en {$facility->name} para el {$startTime->format('d/m/Y H:i')}!");
    }
}
