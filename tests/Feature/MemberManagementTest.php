<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\MembershipPlan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class MemberManagementTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);
    }

    public function test_can_view_members_index(): void
    {
        $response = $this->get(route('socios.index'));

        $response->assertStatus(200);
        $response->assertSee('Padrón General de Socios');
        $response->assertSee('Carlos Benítez');
    }

    public function test_can_filter_members_by_status_and_search(): void
    {
        $response = $this->get(route('socios.index', ['status' => 'in_arrears']));

        $response->assertStatus(200);
        $response->assertSee('María González');

        $searchResponse = $this->get(route('socios.index', ['search' => 'SOC-1001']));
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('Carlos Benítez');
    }

    public function test_can_create_new_member_with_user_account(): void
    {
        $plan = MembershipPlan::first();

        $response = $this->post(route('socios.store'), [
            'membership_plan_id' => $plan->id,
            'member_number' => 'SOC-TEST-99',
            'first_name' => 'Fernando',
            'last_name' => 'López',
            'dni' => '9988776',
            'birth_date' => '1992-06-15',
            'gender' => 'Masculino',
            'phone' => '+595 981 777 666',
            'email' => 'fernando.test@soteclub.com',
            'address' => 'Asunción',
            'status' => 'active',
            'medical_certificate_expires_at' => Carbon::today()->addMonths(6)->format('Y-m-d'),
            'joined_at' => Carbon::today()->format('Y-m-d'),
            'create_user_account' => '1',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('members', [
            'dni' => '9988776',
            'member_number' => 'SOC-TEST-99',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'fernando.test@soteclub.com',
            'role' => 'member',
        ]);

        $member = Member::where('dni', '9988776')->first();
        $response->assertRedirect(route('socios.show', $member));
    }

    public function test_can_add_family_member(): void
    {
        $member = Member::first();

        $response = $this->post(route('socios.family.store', $member), [
            'first_name' => 'Camila',
            'last_name' => $member->last_name,
            'dni' => '7788990',
            'relationship' => 'Hijo/a',
            'birth_date' => '2018-05-10',
            'medical_certificate_expires_at' => Carbon::today()->addMonths(6)->format('Y-m-d'),
        ]);

        $this->assertDatabaseHas('family_members', [
            'member_id' => $member->id,
            'dni' => '7788990',
            'relationship' => 'Hijo/a',
        ]);

        $response->assertRedirect(route('socios.show', $member));
    }

    public function test_can_update_medical_certificate_expiration(): void
    {
        $member = Member::first();
        $newExpiry = Carbon::today()->addYear()->format('Y-m-d');

        $response = $this->post(route('socios.medical.update', $member), [
            'medical_certificate_expires_at' => $newExpiry,
        ]);

        $member->refresh();
        $this->assertEquals($newExpiry, $member->medical_certificate_expires_at->format('Y-m-d'));
        $this->assertTrue($member->hasValidMedicalCertificate());
        $response->assertRedirect(route('socios.show', $member));
    }
}
