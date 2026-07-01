<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('roles')->insertOrIgnore([
            [
                'name' => 'Super Administrateur',
                'slug' => 'superadmin',
                'permissions' => json_encode(['dashboard', 'schools', 'settings']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Directeur',
                'slug' => 'directeur',
                'permissions' => json_encode(['dashboard', 'users', 'settings', 'reports', 'finances']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Enseignant',
                'slug' => 'enseignant',
                'permissions' => json_encode(['dashboard']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Comptable',
                'slug' => 'comptable',
                'permissions' => json_encode(['dashboard', 'finances']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Secrétaire',
                'slug' => 'secretaire',
                'permissions' => json_encode(['dashboard']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        DB::table('roles')->whereIn('slug', [
            'superadmin',
            'directeur',
            'enseignant',
            'comptable',
            'secretaire',
        ])->delete();
    }
};
