<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use App\Models\Facility;
use App\Models\FamilyMember;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class GatekeeperController extends Controller
{
    /**
     * Pantalla de portería y molinete interactivo en vivo.
     */
    public function index(Request $request): View
    {
        $facilities = Facility::where('is_active', true)->orderBy('name')->get();
        $selectedFacilityId = $request->input('facility_id', $facilities->first()?->id);

        $scanResult = session('scan_result');

        // Últimos 10 ingresos de hoy
        $recentLogs = AccessLog::with(['member.membershipPlan', 'familyMember', 'facility'])
            ->whereDate('scanned_at', Carbon::today())
            ->latest('scanned_at')
            ->take(10)
            ->get();

        $todayTotal = AccessLog::whereDate('scanned_at', Carbon::today())->count();
        $todayGranted = AccessLog::whereDate('scanned_at', Carbon::today())->where('access_granted', true)->count();
        $todayRejected = AccessLog::whereDate('scanned_at', Carbon::today())->where('access_granted', false)->count();

        return view('gatekeeper.index', compact(
            'facilities',
            'selectedFacilityId',
            'scanResult',
            'recentLogs',
            'todayTotal',
            'todayGranted',
            'todayRejected'
        ));
    }

    /**
     * Procesa el escaneo en vivo de un socio o familiar.
     */
    public function scan(Request $request)
    {
        $request->validate([
            'identifier' => ['required', 'string'],
            'facility_id' => ['required', 'exists:facilities,id'],
        ]);

        $identifier = trim($request->input('identifier'));
        $facility = Facility::findOrFail($request->input('facility_id'));

        // Buscar primero como socio titular
        $member = Member::with(['membershipPlan', 'familyMembers', 'fees'])
            ->where('member_number', 'ilike', $identifier)
            ->orWhere('dni', $identifier)
            ->orWhere('email', 'ilike', $identifier)
            ->first();

        $familyMember = null;
        if (! $member) {
            // Buscar como familiar adherente
            $familyMember = FamilyMember::with('member.membershipPlan')
                ->where('dni', $identifier)
                ->first();

            if ($familyMember) {
                $member = $familyMember->member;
            }
        }

        if (! $member) {
            $log = AccessLog::create([
                'member_id' => null,
                'family_member_id' => null,
                'facility_id' => $facility->id,
                'user_id' => Auth::id(),
                'access_granted' => false,
                'rejection_reason' => 'Identificación no registrada en el padrón de socios.',
                'scanned_at' => Carbon::now(),
                'notes' => "Lectura escaneada: {$identifier}",
            ]);

            return back()->with('scan_result', [
                'granted' => false,
                'reason' => 'Identificación no encontrada en el sistema.',
                'identifier' => $identifier,
                'facility_name' => $facility->name,
                'member' => null,
            ]);
        }

        // Evaluar condiciones de acceso
        $accessCheck = $member->canAccessFacility($facility);

        // Si es un familiar, validar además el apto médico del familiar si la instalación lo exige
        if ($familyMember && $facility->requires_medical_cert) {
            if (! $familyMember->hasValidMedicalCertificate()) {
                $accessCheck['allowed'] = false;
                $accessCheck['reason'] = "Familiar {$familyMember->fullName}: Apto médico requerido vencido o no presentado.";
            }
        }

        // Registrar auditoría de acceso
        AccessLog::create([
            'member_id' => $member->id,
            'family_member_id' => $familyMember?->id,
            'facility_id' => $facility->id,
            'user_id' => Auth::id(),
            'access_granted' => $accessCheck['allowed'],
            'rejection_reason' => $accessCheck['allowed'] ? null : $accessCheck['reason'],
            'scanned_at' => Carbon::now(),
            'notes' => $familyMember ? "Ingreso familiar: {$familyMember->relationship}" : 'Ingreso titular',
        ]);

        return back()->with('scan_result', [
            'granted' => $accessCheck['allowed'],
            'reason' => $accessCheck['reason'],
            'member' => $member,
            'family_member' => $familyMember,
            'facility_name' => $facility->name,
            'scanned_at' => Carbon::now()->format('H:i:s'),
        ]);
    }

    /**
     * Historial de auditoría de accesos.
     */
    public function history(Request $request): View
    {
        $query = AccessLog::with(['member.membershipPlan', 'familyMember', 'facility', 'gatekeeper']);

        if ($status = $request->input('status')) {
            if ($status === 'granted') {
                $query->where('access_granted', true);
            } elseif ($status === 'rejected') {
                $query->where('access_granted', false);
            }
        }

        if ($facilityId = $request->input('facility_id')) {
            $query->where('facility_id', $facilityId);
        }

        if ($date = $request->input('date')) {
            $query->whereDate('scanned_at', $date);
        }

        $logs = $query->latest('scanned_at')->paginate(20)->withQueryString();
        $facilities = Facility::where('is_active', true)->orderBy('name')->get();

        return view('gatekeeper.history', compact('logs', 'facilities'));
    }
}
