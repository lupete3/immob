<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_visit_the_dashboard(): void
    {
        $agency = \App\Models\Agency::create([
            'name' => 'Test Agency',
            'subscription_status' => 'active',
            'currency' => 'USD',
        ]);

        $role = \App\Models\Role::firstOrCreate(
            ['slug' => \App\Models\Role::DIRECTEUR],
            [
                'name' => 'Directeur',
                'permissions' => \App\Models\Role::getPermissionsFor(\App\Models\Role::DIRECTEUR),
            ]
        );

        $user = User::factory()->create([
            'agency_id' => $agency->id,
            'role_id' => $role->id,
            'is_active' => true,
        ]);

        $this->actingAs($user);

        $response = $this->get(route('dashboard'));
        $response->assertOk();
    }
}
