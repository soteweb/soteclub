<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    /**
     * Catálogo de instalaciones.
     */
    public function index(): View
    {
        $facilities = Facility::withCount([
            'bookings' => fn ($q) => $q->whereIn('status', ['confirmed', 'pending']),
        ])
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('facilities.index', compact('facilities'));
    }

    /**
     * Guarda una nueva instalación.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', 'string', 'in:free_by_fee,exclusive_rent,slot_rent'],
            'description' => ['nullable', 'string'],
            'capacity' => ['required', 'integer', 'min:1'],
            'hourly_rate' => ['required', 'numeric', 'min:0'],
            'requires_medical_cert' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'rules' => ['nullable', 'string'],
        ]);

        $validated['requires_medical_cert'] = $request->boolean('requires_medical_cert');
        $validated['is_active'] = $request->boolean('is_active', true);

        Facility::create($validated);

        return redirect()->route('instalaciones.index')
            ->with('success', 'Instalación creada correctamente.');
    }

    /**
     * Actualiza datos de la instalación.
     */
    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', 'string', 'in:free_by_fee,exclusive_rent,slot_rent'],
            'description' => ['nullable', 'string'],
            'capacity' => ['required', 'integer', 'min:1'],
            'hourly_rate' => ['required', 'numeric', 'min:0'],
            'requires_medical_cert' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'rules' => ['nullable', 'string'],
        ]);

        $validated['requires_medical_cert'] = $request->boolean('requires_medical_cert');
        $validated['is_active'] = $request->boolean('is_active', true);

        $facility->update($validated);

        return redirect()->route('instalaciones.index')
            ->with('success', 'Instalación actualizada correctamente.');
    }
}
