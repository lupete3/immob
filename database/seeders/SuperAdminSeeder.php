<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::where('slug', Role::SUPERADMIN)->first();

        if ($role) {
            User::updateOrCreate(
                ['email' => 'admin@immobilier.pro'],
                [
                    'name' => 'Admin Global',
                    'password' => Hash::make('superadmin'),
                    'role_id' => $role->id,
                    'agency_id' => null,
                    'is_active' => true,
                ]
            );
        }
    }
}
