<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class GatekeeperAccessTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $gatekeeper = User::where('role', 'gatekeeper')->first();
        $this->actingAs($gatekeeper);
    }

    public function test_can_view_gatekeeper_dashboard(): void
    {
        $response = $this->get(route('porteria.index'));

        $response->assertStatus(200);
        $response->assertSee('Control de Acceso en Portería');
    }

    public function test_scan_grants_access_for_active_member_with_valid_medical_cert(): void
    {
        $member = Member::where('status', 'active')
            ->whereNotNull('medical_certificate_expires_at')
            ->where('medical_certificate_expires_at', '>', now())
            ->first();

        $facility = Facility::where('requires_medical_cert', true)->first();

        $response = $this->post(route('porteria.scan'), [
            'identifier' => $member->member_number,
            'facility_id' => $facility->id,
        ]);

        $response->assertSessionHas('scan_result');
        $result = session('scan_result');
        $this->assertTrue($result['granted']);

        // Verificar que quedó registrado en auditoría
        $this->assertDatabaseHas('access_logs', [
            'member_id' => $member->id,
            'facility_id' => $facility->id,
            'access_granted' => true,
        ]);
    }

    public function test_scan_rejects_access_for_member_in_arrears(): void
    {
        $memberInArrears = Member::where('status', 'in_arrears')->first();
        $facility = Facility::first();

        $response = $this->post(route('porteria.scan'), [
            'identifier' => $memberInArrears->member_number,
            'facility_id' => $facility->id,
        ]);

        $response->assertSessionHas('scan_result');
        $result = session('scan_result');
        $this->assertFalse($result['granted']);
        $this->assertStringContainsString('mora', strtolower($result['reason']));

        $this->assertDatabaseHas('access_logs', [
            'member_id' => $memberInArrears->id,
            'facility_id' => $facility->id,
            'access_granted' => false,
        ]);
    }

    public function test_scan_rejects_access_when_medical_certificate_is_expired_for_pool(): void
    {
        // Roberto Gómez (SOC-1003) tiene apto vencido
        $member = Member::where('member_number', 'SOC-1003')->first();
        $pool = Facility::where('name', 'Piscina Principal Olímpica')->first();

        $response = $this->post(route('porteria.scan'), [
            'identifier' => $member->dni,
            'facility_id' => $pool->id,
        ]);

        $response->assertSessionHas('scan_result');
        $result = session('scan_result');
        $this->assertFalse($result['granted']);
        $this->assertStringContainsString('médico', strtolower($result['reason']));
    }

    public function test_can_view_access_history_audit(): void
    {
        $response = $this->get(route('accesos.index'));

        $response->assertStatus(200);
        $response->assertSee('Auditoría y Registro Histórico de Accesos');
    }
}
