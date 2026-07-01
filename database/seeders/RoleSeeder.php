<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Propriétaire / Administrateur',
                'slug' => Role::DIRECTEUR,
                'permissions' => Role::getPermissionsFor(Role::DIRECTEUR),
            ],
            [
                'name' => 'Agent commercial',
                'slug' => Role::ENSEIGNANT,
                'permissions' => Role::getPermissionsFor(Role::ENSEIGNANT),
            ],
            [
                'name' => 'Comptable',
                'slug' => Role::COMPTABLE,
                'permissions' => Role::getPermissionsFor(Role::COMPTABLE),
            ],
            [
                'name' => 'Assistant administratif',
                'slug' => Role::SECRETAIRE,
                'permissions' => Role::getPermissionsFor(Role::SECRETAIRE),
            ],
            [
                'name' => 'Super Administrateur',
                'slug' => Role::SUPERADMIN,
                'permissions' => Role::getPermissionsFor(Role::SUPERADMIN),
            ],
        ];

        foreach ($roles as $roleData) {
            Role::updateOrCreate(
                ['slug' => $roleData['slug']],
                $roleData
            );
        }
    }
}
