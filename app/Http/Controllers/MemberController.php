<?php

namespace App\Http\Controllers;

use App\Models\FamilyMember;
use App\Models\Member;
use App\Models\MembershipPlan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberController extends Controller
{
    /**
     * Padrón de socios con búsqueda y filtros reactivos.
     */
    public function index(Request $request): View
    {
        $query = Member::with(['membershipPlan', 'familyMembers', 'fees']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'ilike', "%{$search}%")
                    ->orWhere('last_name', 'ilike', "%{$search}%")
                    ->orWhere('dni', 'like', "%{$search}%")
                    ->orWhere('member_number', 'ilike', "%{$search}%")
                    ->orWhere('email', 'ilike', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($planId = $request->input('plan_id')) {
            $query->where('membership_plan_id', $planId);
        }

        $members = $query->orderBy('first_name')->paginate(12)->withQueryString();
        $plans = MembershipPlan::where('is_active', true)->orderBy('name')->get();

        return view('members.index', compact('members', 'plans'));
    }

    /**
     * Formulario de alta de socio.
     */
    public function create(): View
    {
        $plans = MembershipPlan::where('is_active', true)->orderBy('name')->get();

        // Sugerir número de socio siguiente
        $lastMemberId = Member::max('id') ?? 1000;
        $suggestedNumber = 'SOC-'.($lastMemberId + 1);

        return view('members.create', compact('plans', 'suggestedNumber'));
    }

    /**
     * Guarda un nuevo socio y opcionalmente su cuenta de usuario.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'membership_plan_id' => ['required', 'exists:membership_plans,id'],
            'member_number' => ['required', 'string', 'max:50', 'unique:members,member_number'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'dni' => ['required', 'string', 'max:30', 'unique:members,dni'],
            'birth_date' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'max:20'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'address' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['active', 'in_arrears', 'suspended', 'inactive'])],
            'medical_certificate_expires_at' => ['nullable', 'date'],
            'joined_at' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'create_user_account' => ['nullable', 'boolean'],
        ]);

        $userId = null;
        if ($request->boolean('create_user_account') && ! empty($validated['email'])) {
            $user = User::create([
                'name' => "{$validated['first_name']} {$validated['last_name']}",
                'email' => strtolower($validated['email']),
                'password' => Hash::make($request->input('password', 'socio123')),
                'role' => 'member',
                'phone' => $validated['phone'],
            ]);
            $userId = $user->id;
        }

        $member = Member::create([
            'user_id' => $userId,
            'membership_plan_id' => $validated['membership_plan_id'],
            'member_number' => strtoupper($validated['member_number']),
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'dni' => $validated['dni'],
            'birth_date' => $validated['birth_date'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'] ?? null,
            'status' => $validated['status'],
            'medical_certificate_expires_at' => $validated['medical_certificate_expires_at'] ?? null,
            'joined_at' => $validated['joined_at'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('socios.show', $member)
            ->with('success', "¡Socio {$member->fullName} registrado con éxito con el carnet {$member->member_number}!");
    }

    /**
     * Ficha integral del socio.
     */
    public function show(Member $member): View
    {
        $member->load([
            'membershipPlan',
            'familyMembers',
            'fees' => fn ($q) => $q->latest(),
            'payments' => fn ($q) => $q->latest(),
            'bookings.facility',
            'accessLogs.facility',
        ]);

        return view('members.show', compact('member'));
    }

    /**
     * Formulario de edición.
     */
    public function edit(Member $member): View
    {
        $plans = MembershipPlan::where('is_active', true)->orderBy('name')->get();

        return view('members.edit', compact('member', 'plans'));
    }

    /**
     * Actualiza datos del socio.
     */
    public function update(Request $request, Member $member): RedirectResponse
    {
        $validated = $request->validate([
            'membership_plan_id' => ['required', 'exists:membership_plans,id'],
            'member_number' => ['required', 'string', 'max:50', Rule::unique('members')->ignore($member->id)],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'dni' => ['required', 'string', 'max:30', Rule::unique('members')->ignore($member->id)],
            'birth_date' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'max:20'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['active', 'in_arrears', 'suspended', 'inactive'])],
            'medical_certificate_expires_at' => ['nullable', 'date'],
            'joined_at' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $member->update($validated);

        return redirect()->route('socios.show', $member)
            ->with('success', 'Ficha del socio actualizada correctamente.');
    }

    /**
     * Agrega un familiar / adherente.
     */
    public function storeFamilyMember(Request $request, Member $member): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'dni' => ['required', 'string', 'max:30'],
            'relationship' => ['required', 'string', 'max:50'],
            'birth_date' => ['nullable', 'date'],
            'medical_certificate_expires_at' => ['nullable', 'date'],
        ]);

        $member->familyMembers()->create($validated);

        return redirect()->route('socios.show', $member)
            ->with('success', 'Familiar adherente agregado con éxito.');
    }

    /**
     * Elimina un familiar adherente.
     */
    public function destroyFamilyMember(FamilyMember $familyMember): RedirectResponse
    {
        $member = $familyMember->member;
        $familyMember->delete();

        return redirect()->route('socios.show', $member)
            ->with('success', 'Familiar adherente eliminado.');
    }

    /**
     * Actualiza la fecha de vencimiento del apto médico.
     */
    public function updateMedicalCert(Request $request, Member $member): RedirectResponse
    {
        $validated = $request->validate([
            'medical_certificate_expires_at' => ['required', 'date'],
        ]);

        $member->update($validated);

        return redirect()->route('socios.show', $member)
            ->with('success', 'Apto médico actualizado hasta el '.Carbon::parse($validated['medical_certificate_expires_at'])->format('d/m/Y'));
    }
}
