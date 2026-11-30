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

class BookingController extends Controller
{
    /**
     * Calendario y listado de reservas.
     */
    public function index(Request $request): View
    {
        $selectedDate = $request->input('date', Carbon::today()->format('Y-m-d'));
        $facilityId = $request->input('facility_id');

        $query = Booking::with(['facility', 'member', 'creator', 'eventGuests'])
            ->whereDate('start_time', $selectedDate);

        if ($facilityId && $facilityId !== 'all') {
            $query->where('facility_id', $facilityId);
        }

        $bookings = $query->orderBy('start_time')->get();

        $facilities = Facility::where('is_active', true)->orderBy('name')->get();
        $members = Member::where('status', 'active')
            ->select(['id', 'first_name', 'last_name', 'member_number', 'dni'])
            ->orderBy('first_name')
            ->get();

        return view('bookings.index', compact('bookings', 'facilities', 'members', 'selectedDate', 'facilityId'));
    }

    /**
     * Registra una nueva reserva con validaciones estrictas de negocio.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'facility_id' => ['required', 'exists:facilities,id'],
            'member_id' => ['required', 'exists:members,id'],
            'start_time' => ['required', 'date'],
            'end_time' => ['required', 'date', 'after:start_time'],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'deposit_paid' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $member = Member::findOrFail($validated['member_id']);
        $facility = Facility::findOrFail($validated['facility_id']);
        $startTime = Carbon::parse($validated['start_time']);
        $endTime = Carbon::parse($validated['end_time']);

        // Regla 1: El socio debe estar al día (sin mora ni suspensión)
        $accessCheck = $member->canAccessFacility($facility);
        if (! $accessCheck['allowed']) {
            return back()->withInput()->with('error', "No es posible reservar: {$accessCheck['reason']}");
        }

        // Regla 2: Validar que no haya solapamiento de horarios
        if (! $facility->isAvailableBetween($startTime, $endTime)) {
            return back()->withInput()->with('error', "La instalación '{$facility->name}' ya se encuentra reservada en el rango seleccionado.");
        }

        // Calcular costo por defecto si no se especificó y la instalación tiene tarifa
        $cost = $validated['cost'] ?? 0;
        if (! $cost && $facility->hourly_rate > 0) {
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
            'deposit_paid' => $validated['deposit_paid'] ?? 0,
            'status' => 'confirmed',
            'notes' => $validated['notes'],
        ]);

        return redirect()->route('reservas.index', ['date' => $startTime->format('Y-m-d')])
            ->with('success', "¡Reserva confirmada exitosamente para {$member->fullName} en {$facility->name}!");
    }

    /**
     * Cancela una reserva existente.
     */
    public function cancel(Booking $booking): RedirectResponse
    {
        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'La reserva ha sido cancelada.');
    }
}
