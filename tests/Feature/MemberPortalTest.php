<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class MemberPortalTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $socioUser = User::where('role', 'member')->first();
        $this->actingAs($socioUser);
    }

    public function test_can_view_digital_member_card(): void
    {
        $response = $this->get(route('socio.carnet'));

        $response->assertStatus(200);
        $response->assertSee('Carnet Digital');
        $response->assertSee('SOC-1001');
        $response->assertSee('Carlos Benítez');
    }

    public function test_can_view_my_fees_and_payments(): void
    {
        $response = $this->get(route('socio.cuotas'));

        $response->assertStatus(200);
        $response->assertSee('Mis Cuotas');
        $response->assertSee('Estado de Cuenta');
    }

    public function test_can_view_my_bookings_page(): void
    {
        $response = $this->get(route('socio.reservas'));

        $response->assertStatus(200);
        $response->assertSee('Portal del Socio');
        $response->assertSee('Solicitar Nuevo Turno o Alquiler');
    }

    public function test_member_can_create_online_booking(): void
    {
        $facility = Facility::where('type', 'slot_rent')->first();

        $startTime = Carbon::tomorrow()->setHour(12)->setMinute(0);
        $endTime = Carbon::tomorrow()->setHour(13)->setMinute(30);

        $response = $this->post(route('socio.reservas.store'), [
            'facility_id' => $facility->id,
            'start_time' => $startTime->format('Y-m-d H:i:s'),
            'end_time' => $endTime->format('Y-m-d H:i:s'),
            'notes' => 'Reserva online vía móvil',
        ]);

        $this->assertDatabaseHas('bookings', [
            'facility_id' => $facility->id,
            'status' => 'confirmed',
        ]);

        $response->assertRedirect(route('socio.reservas'));
    }

    public function test_member_is_blocked_from_administrative_staff_routes(): void
    {
        // El socio intenta acceder a Caja, Padrón, Portería, etc.
        $this->get(route('caja.index'))->assertRedirect(route('socio.carnet'));
        $this->get(route('socios.index'))->assertRedirect(route('socio.carnet'));
        $this->get(route('porteria.index'))->assertRedirect(route('socio.carnet'));
        $this->get(route('cuotas.index'))->assertRedirect(route('socio.carnet'));
        $this->get(route('accesos.index'))->assertRedirect(route('socio.carnet'));
    }

    public function test_member_sidebar_does_not_render_admin_sections(): void
    {
        $response = $this->get(route('socio.carnet'));

        $response->assertStatus(200);
        $response->assertDontSee('Operaciones Diarias');
        $response->assertDontSee('Padrón de Socios');
        $response->assertDontSee('Caja & Cobranzas');
        $response->assertDontSee('Cuotas & Facturación');
        $response->assertSee('Mi Cuenta de Socio');
        $response->assertSee('Mi Carnet Digital');
    }
}
