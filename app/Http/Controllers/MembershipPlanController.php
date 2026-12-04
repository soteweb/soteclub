<?php

namespace App\Http\Controllers;

use App\Models\MembershipPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MembershipPlanController extends Controller
{
    /**
     * Catálogo y configuración de planes de membresía.
     */
    public function index(): View
    {
        $plans = MembershipPlan::withCount([
            'members',
            'members as active_members_count' => fn ($q) => $q->where('status', 'active'),
        ])
            ->orderByDesc('is_active')
            ->orderBy('monthly_fee')
            ->get();

        $activePlansCount = $plans->where('is_active', true)->count();
        $totalMembersCount = (int) $plans->sum('members_count');
        $estimatedMonthlyRevenue = (float) $plans->sum(
            fn (MembershipPlan $plan): float => (float) $plan->monthly_fee * $plan->active_members_count
        );

        return view('plans.index', compact(
            'plans',
            'activePlansCount',
            'totalMembersCount',
            'estimatedMonthlyRevenue'
        ));
    }

    /**
     * Crea un nuevo plan de membresía.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:50', 'unique:membership_plans,code'],
            'monthly_fee' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'includes_pool' => ['nullable', 'boolean'],
            'includes_gym' => ['nullable', 'boolean'],
            'max_family_members' => ['required', 'integer', 'min:0', 'max:50'],
            'guest_free_quota' => ['required', 'integer', 'min:0', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['includes_pool'] = $request->boolean('includes_pool');
        $validated['includes_gym'] = $request->boolean('includes_gym');
        $validated['is_active'] = $request->boolean('is_active', true);

        MembershipPlan::create($validated);

        return redirect()->route('planes.index')
            ->with('success', 'Plan de membresía creado correctamente.');
    }

    /**
     * Actualiza un plan de membresía existente.
     */
    public function update(Request $request, MembershipPlan $membershipPlan): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:50', Rule::unique('membership_plans', 'code')->ignore($membershipPlan->id)],
            'monthly_fee' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'includes_pool' => ['nullable', 'boolean'],
            'includes_gym' => ['nullable', 'boolean'],
            'max_family_members' => ['required', 'integer', 'min:0', 'max:50'],
            'guest_free_quota' => ['required', 'integer', 'min:0', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['includes_pool'] = $request->boolean('includes_pool');
        $validated['includes_gym'] = $request->boolean('includes_gym');
        $validated['is_active'] = $request->boolean('is_active');

        $membershipPlan->update($validated);

        return redirect()->route('planes.index')
            ->with('success', 'Plan de membresía actualizado correctamente.');
    }

    /**
     * Activa o desactiva un plan sin afectar a los socios históricos.
     */
    public function toggleStatus(MembershipPlan $membershipPlan): RedirectResponse
    {
        $membershipPlan->update([
            'is_active' => ! $membershipPlan->is_active,
        ]);

        $statusLabel = $membershipPlan->is_active ? 'activado' : 'desactivado';

        return redirect()->route('planes.index')
            ->with('success', "Plan «{$membershipPlan->name}» {$statusLabel} correctamente.");
    }

    /**
     * Elimina un plan únicamente si no tiene socios asociados.
     */
    public function destroy(MembershipPlan $membershipPlan): RedirectResponse
    {
        if ($membershipPlan->members()->exists()) {
            return redirect()->route('planes.index')
                ->with('error', 'No se puede eliminar un plan con socios asociados. Desactívalo en su lugar.');
        }

        $membershipPlan->delete();

        return redirect()->route('planes.index')
            ->with('success', 'Plan de membresía eliminado correctamente.');
    }
}
