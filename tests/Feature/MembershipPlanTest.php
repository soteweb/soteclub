<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\MembershipPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class MembershipPlanTest extends TestCase
{
    use DatabaseTransactions;

    public function test_staff_can_view_membership_plans_index(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        MembershipPlan::create([
            'name' => 'Plan Familiar Integral',
            'code' => 'FAM-INT',
            'monthly_fee' => 250000,
            'includes_pool' => true,
            'includes_gym' => true,
            'max_family_members' => 4,
            'guest_free_quota' => 3,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('planes.index'));

        $response->assertOk();
        $response->assertSee('Plan Familiar Integral');
        $response->assertSee('FAM-INT');
    }

    public function test_member_cannot_access_membership_plans_configuration(): void
    {
        $memberUser = User::factory()->create(['role' => 'member']);

        $response = $this->actingAs($memberUser)->get(route('planes.index'));

        $response->assertRedirect(route('socio.carnet'));
    }

    public function test_staff_can_create_and_update_membership_plan(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $createResponse = $this->actingAs($admin)->post(route('planes.store'), [
            'name' => 'Plan Deportivo Joven',
            'code' => 'dep-joven',
            'monthly_fee' => 120000,
            'description' => 'Acceso completo a canchas y gimnasio.',
            'includes_pool' => '1',
            'includes_gym' => '1',
            'max_family_members' => 0,
            'guest_free_quota' => 2,
            'is_active' => '1',
        ]);

        $createResponse->assertRedirect(route('planes.index'));
        $this->assertDatabaseHas('membership_plans', [
            'name' => 'Plan Deportivo Joven',
            'code' => 'DEP-JOVEN',
            'monthly_fee' => 120000,
            'guest_free_quota' => 2,
            'is_active' => true,
        ]);

        $plan = MembershipPlan::where('code', 'DEP-JOVEN')->firstOrFail();

        $updateResponse = $this->actingAs($admin)->put(route('planes.update', $plan), [
            'name' => 'Plan Deportivo Joven Plus',
            'code' => 'DEP-JOVEN',
            'monthly_fee' => 135000,
            'description' => 'Actualizado con más beneficios.',
            'includes_pool' => '1',
            'max_family_members' => 1,
            'guest_free_quota' => 4,
            'is_active' => '1',
        ]);

        $updateResponse->assertRedirect(route('planes.index'));
        $this->assertDatabaseHas('membership_plans', [
            'id' => $plan->id,
            'name' => 'Plan Deportivo Joven Plus',
            'monthly_fee' => 135000,
            'includes_gym' => false,
            'max_family_members' => 1,
            'guest_free_quota' => 4,
        ]);
    }

    public function test_staff_can_toggle_plan_status_and_cannot_delete_plan_with_members(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $plan = MembershipPlan::create([
            'name' => 'Plan Clásico',
            'code' => 'CLASICO',
            'monthly_fee' => 150000,
            'includes_pool' => true,
            'includes_gym' => false,
            'max_family_members' => 2,
            'guest_free_quota' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->patch(route('planes.toggle', $plan))
            ->assertRedirect(route('planes.index'));

        $this->assertFalse($plan->fresh()->is_active);

        Member::create([
            'membership_plan_id' => $plan->id,
            'member_number' => 'SOC-9001',
            'first_name' => 'Ana',
            'last_name' => 'López',
            'dni' => '4567890',
            'email' => 'ana@example.com',
            'status' => 'active',
            'join_date' => now()->toDateString(),
        ]);

        $this->actingAs($admin)
            ->delete(route('planes.destroy', $plan))
            ->assertRedirect(route('planes.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('membership_plans', ['id' => $plan->id]);
    }

    public function test_staff_can_delete_empty_plan(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $plan = MembershipPlan::create([
            'name' => 'Plan Temporal',
            'code' => 'TEMP-01',
            'monthly_fee' => 90000,
            'includes_pool' => false,
            'includes_gym' => false,
            'max_family_members' => 0,
            'guest_free_quota' => 0,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->delete(route('planes.destroy', $plan))
            ->assertRedirect(route('planes.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('membership_plans', ['id' => $plan->id]);
    }
}
