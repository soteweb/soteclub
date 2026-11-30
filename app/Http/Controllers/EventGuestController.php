<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\EventGuest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventGuestController extends Controller
{
    /**
     * Muestra la lista de invitados para una reserva de salón/quincho específica.
     */
    public function index(Booking $booking): View
    {
        $booking->load(['facility', 'member', 'eventGuests' => fn ($q) => $q->orderBy('full_name')]);

        $totalGuests = $booking->eventGuests->count();
        $enteredCount = $booking->eventGuests->where('status', 'entered')->count();
        $pendingCount = $totalGuests - $enteredCount;

        return view('events.guests', compact('booking', 'totalGuests', 'enteredCount', 'pendingCount'));
    }

    /**
     * Carga uno o varios invitados a la lista del evento.
     */
    public function store(Request $request, Booking $booking): RedirectResponse
    {
        // Soporta carga individual o pegado masivo de lista
        if ($request->filled('bulk_guests')) {
            $lines = explode("\n", $request->input('bulk_guests'));
            $count = 0;

            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line)) {
                    continue;
                }

                // Espera formato "Nombre Completo, DNI" o "Nombre Completo - DNI" o solo nombre
                $parts = preg_split('/[,;\t\-]/', $line, 2);
                $name = trim($parts[0]);
                $dni = isset($parts[1]) ? trim($parts[1]) : '';

                if (! empty($name)) {
                    $booking->eventGuests()->create([
                        'full_name' => $name,
                        'dni' => $dni,
                        'status' => 'pending',
                    ]);
                    $count++;
                }
            }

            return back()->with('success', "Se importaron {$count} invitados a la lista del evento.");
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'dni' => ['nullable', 'string', 'max:30'],
            'phone' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['dni'] = $validated['dni'] ?? 'Sin DNI';
        $validated['status'] = 'pending';

        $booking->eventGuests()->create($validated);

        return back()->with('success', "Invitado {$validated['full_name']} agregado a la lista del evento.");
    }

    /**
     * Quita a un invitado de la lista.
     */
    public function destroy(EventGuest $eventGuest): RedirectResponse
    {
        $eventGuest->delete();

        return back()->with('success', 'Invitado eliminado de la lista.');
    }

    /**
     * Valida y marca el ingreso del invitado en portería.
     */
    public function checkIn(EventGuest $eventGuest): RedirectResponse
    {
        $eventGuest->markAsEntered();

        return back()->with('success', "Ingreso registrado al evento para: {$eventGuest->full_name}.");
    }
}
