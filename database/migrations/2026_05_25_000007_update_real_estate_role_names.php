<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('roles')->where('slug', 'directeur')->update(['name' => 'Propriétaire / Administrateur']);
        DB::table('roles')->where('slug', 'enseignant')->update(['name' => 'Agent commercial']);
        DB::table('roles')->where('slug', 'secretaire')->update(['name' => 'Assistant administratif']);
    }

    public function down(): void
    {
        DB::table('roles')->where('slug', 'directeur')->update(['name' => 'Directeur']);
        DB::table('roles')->where('slug', 'enseignant')->update(['name' => 'Enseignant']);
        DB::table('roles')->where('slug', 'secretaire')->update(['name' => 'Secrétaire']);
    }
};
