<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function createTenantUser(array $attributes = []): \App\Models\User
    {
        $agency = \App\Models\Agency::firstOrCreate(
            ['email' => 'test@agency.com'],
            [
                'name' => 'Test Agency',
                'subscription_status' => 'active',
                'currency' => 'USD',
            ]
        );

        $role = \App\Models\Role::firstOrCreate(
            ['slug' => \App\Models\Role::DIRECTEUR],
            [
                'name' => 'Directeur',
                'permissions' => \App\Models\Role::getPermissionsFor(\App\Models\Role::DIRECTEUR),
            ]
        );

        return \App\Models\User::factory()->create(array_merge([
            'agency_id' => $agency->id,
            'role_id' => $role->id,
            'is_active' => true,
        ], $attributes));
    }
}
