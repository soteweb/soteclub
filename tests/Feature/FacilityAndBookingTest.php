<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\Member;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class FacilityAndBookingTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);
    }

    public function test_can_view_facilities_catalog(): void
    {
        $response = $this->get(route('instalaciones.index'));

        $response->assertStatus(200);
        $response->assertSee('Catálogo de Instalaciones');
        $response->assertSee('Piscina Principal Olímpica');
    }

    public function test_can_create_new_facility(): void
    {
        $response = $this->post(route('instalaciones.store'), [
            'name' => 'Cancha de Squash 1',
            'type' => 'slot_rent',
            'capacity' => 2,
            'hourly_rate' => 50000,
            'description' => 'Cancha cubierta de squash con piso flotante',
            'requires_medical_cert' => 0,
            'is_active' => 1,
        ]);

        $this->assertDatabaseHas('facilities', [
            'name' => 'Cancha de Squash 1',
            'type' => 'slot_rent',
        ]);

        $response->assertRedirect(route('instalaciones.index'));
    }

    public function test_active_member_can_book_facility(): void
    {
        $member = Member::where('status', 'active')->first();
        $facility = Facility::where('type', 'slot_rent')->first();

        $startTime = Carbon::tomorrow()->setHour(10)->setMinute(0);
        $endTime = Carbon::tomorrow()->setHour(11)->setMinute(30);

        $response = $this->post(route('reservas.store'), [
            'facility_id' => $facility->id,
            'member_id' => $member->id,
            'start_time' => $startTime->format('Y-m-d H:i:s'),
            'end_time' => $endTime->format('Y-m-d H:i:s'),
            'cost' => 60000,
            'deposit_paid' => 30000,
            'notes' => 'Turno de práctica matutina',
        ]);

        $this->assertDatabaseHas('bookings', [
            'facility_id' => $facility->id,
            'member_id' => $member->id,
            'status' => 'confirmed',
        ]);

        $response->assertRedirect(route('reservas.index', ['date' => $startTime->format('Y-m-d')]));
    }

    public function test_cannot_book_when_schedule_overlaps(): void
    {
        $member = Member::where('status', 'active')->first();
        $facility = Facility::where('type', 'slot_rent')->first();

        $startTime = Carbon::tomorrow()->setHour(15)->setMinute(0);
        $endTime = Carbon::tomorrow()->setHour(16)->setMinute(30);

        // Crear la primera reserva
        Booking::create([
            'facility_id' => $facility->id,
            'member_id' => $member->id,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'cost' => 50000,
            'status' => 'confirmed',
        ]);

        // Intentar crear una segunda reserva en el mismo horario
        $response = $this->post(route('reservas.store'), [
            'facility_id' => $facility->id,
            'member_id' => $member->id,
            'start_time' => $startTime->copy()->addMinutes(15)->format('Y-m-d H:i:s'),
            'end_time' => $endTime->copy()->addMinutes(15)->format('Y-m-d H:i:s'),
        ]);

        $response->assertSessionHas('error');
    }

    public function test_member_in_arrears_cannot_book(): void
    {
        $memberInArrears = Member::where('status', 'in_arrears')->first();
        $facility = Facility::first();

        $startTime = Carbon::tomorrow()->setHour(17)->setMinute(0);
        $endTime = Carbon::tomorrow()->setHour(18)->setMinute(0);

        $response = $this->post(route('reservas.store'), [
            'facility_id' => $facility->id,
            'member_id' => $memberInArrears->id,
            'start_time' => $startTime->format('Y-m-d H:i:s'),
            'end_time' => $endTime->format('Y-m-d H:i:s'),
        ]);

        $response->assertSessionHas('error');
    }
}
