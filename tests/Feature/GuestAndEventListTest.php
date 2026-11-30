<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\DailyPass;
use App\Models\EventGuest;
use App\Models\Facility;
use App\Models\Member;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class GuestAndEventListTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);
    }

    public function test_can_view_daily_passes_index(): void
    {
        $response = $this->get(route('invitados.index'));

        $response->assertStatus(200);
        $response->assertSee('Control de Invitados');
        $response->assertSee('Pases Diarios');
    }

    public function test_can_issue_daily_pass_with_free_quota(): void
    {
        $member = Member::where('status', 'active')->first();
        $facility = Facility::first();

        $response = $this->post(route('invitados.store'), [
            'member_id' => $member->id,
            'guest_name' => 'Luis Almada',
            'guest_dni' => '4455667',
            'guest_phone' => '+595 981 999 111',
            'facility_id' => $facility->id,
            'pass_date' => Carbon::today()->format('Y-m-d'),
            'payment_method' => 'free_quota',
            'notes' => 'Invitación de fin de semana',
        ]);

        $this->assertDatabaseHas('daily_passes', [
            'member_id' => $member->id,
            'guest_name' => 'Luis Almada',
            'guest_dni' => '4455667',
            'payment_method' => 'free_quota',
            'fee_amount' => 0,
            'status' => 'issued',
        ]);

        $response->assertRedirect(route('invitados.index'));
    }

    public function test_cannot_issue_pass_if_member_is_in_arrears(): void
    {
        $memberInArrears = Member::where('status', 'in_arrears')->first();

        $response = $this->post(route('invitados.store'), [
            'member_id' => $memberInArrears->id,
            'guest_name' => 'Invitado Rechazado',
            'guest_dni' => '1122334',
            'pass_date' => Carbon::today()->format('Y-m-d'),
            'payment_method' => 'cash',
        ]);

        $response->assertSessionHas('error');
    }

    public function test_can_checkin_daily_pass_at_gatekeeper(): void
    {
        $member = Member::where('status', 'active')->first();
        $pass = DailyPass::create([
            'member_id' => $member->id,
            'guest_name' => 'Marcos Díaz',
            'guest_dni' => '5566778',
            'pass_date' => Carbon::today(),
            'payment_method' => 'cash',
            'fee_amount' => 35000,
            'status' => 'issued',
        ]);

        $response = $this->post(route('invitados.checkin', $pass));

        $pass->refresh();
        $this->assertEquals('used', $pass->status);
        $this->assertNotNull($pass->scanned_at);
        $response->assertSessionHas('success');
    }

    public function test_can_view_event_guest_list_and_add_individual_guest(): void
    {
        $booking = Booking::first();

        $response = $this->get(route('eventos.guests.index', $booking));
        $response->assertStatus(200);
        $response->assertSee('Lista Oficial de Invitados al Evento');

        // Agregar invitado individual
        $addResponse = $this->post(route('eventos.guests.store', $booking), [
            'full_name' => 'Clara Benítez',
            'dni' => '6677889',
            'phone' => '+595 981 123 789',
        ]);

        $this->assertDatabaseHas('event_guests', [
            'booking_id' => $booking->id,
            'full_name' => 'Clara Benítez',
            'dni' => '6677889',
            'status' => 'pending',
        ]);

        $addResponse->assertSessionHas('success');
    }

    public function test_can_import_bulk_guests_to_event(): void
    {
        $booking = Booking::first();

        $bulkText = "Mariana Ríos, 3344556\nEsteban Insfrán, 2233445\nRodrigo Aquino";

        $response = $this->post(route('eventos.guests.store', $booking), [
            'bulk_guests' => $bulkText,
        ]);

        $this->assertDatabaseHas('event_guests', [
            'booking_id' => $booking->id,
            'full_name' => 'Mariana Ríos',
            'dni' => '3344556',
        ]);

        $this->assertDatabaseHas('event_guests', [
            'booking_id' => $booking->id,
            'full_name' => 'Esteban Insfrán',
            'dni' => '2233445',
        ]);

        $this->assertDatabaseHas('event_guests', [
            'booking_id' => $booking->id,
            'full_name' => 'Rodrigo Aquino',
        ]);

        $response->assertSessionHas('success');
    }

    public function test_can_checkin_guest_at_event(): void
    {
        $booking = Booking::first();
        $guest = EventGuest::create([
            'booking_id' => $booking->id,
            'full_name' => 'Sonia Vera',
            'dni' => '4488990',
            'status' => 'pending',
        ]);

        $response = $this->post(route('eventos.guests.checkin', $guest));

        $guest->refresh();
        $this->assertEquals('entered', $guest->status);
        $this->assertNotNull($guest->entered_at);
        $response->assertSessionHas('success');
    }
}
