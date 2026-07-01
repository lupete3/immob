<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\Role;
use App\Models\User;
use App\Models\Plot;
use App\Models\Client;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AgencySeeder extends Seeder
{
    public function run(): void
    {
        // 1. Créer une agence de démonstration
        $agency = Agency::updateOrCreate(
            ['email' => 'contact@alliance-immo.pro'],
            [
                'name' => 'Alliance Immobilier Goma',
                'phone' => '+243999999999',
                'address' => 'Boulevard Kanyamuhanga, Goma, RDC',
                'subscription_status' => 'active',
                'currency' => 'USD',
                'locale' => 'fr',
            ]
        );

        // 2. Récupérer les rôles existants
        $directorRole = Role::where('slug', Role::DIRECTEUR)->first();
        $secretaireRole = Role::where('slug', Role::SECRETAIRE)->first();

        // 3. Créer un utilisateur Directeur (Propriétaire d'agence)
        if ($directorRole) {
            User::updateOrCreate(
                ['email' => 'directeur@alliance.pro'],
                [
                    'name' => 'Benoît Perez',
                    'password' => Hash::make('password'),
                    'role_id' => $directorRole->id,
                    'agency_id' => $agency->id,
                    'phone' => '+243991234567',
                    'is_active' => true,
                    'locale' => 'fr',
                ]
            );
        }

        // 4. Créer un utilisateur Assistant / Secrétaire
        if ($secretaireRole) {
            User::updateOrCreate(
                ['email' => 'assistant@alliance.pro'],
                [
                    'name' => 'Marie Lwambo',
                    'password' => Hash::make('password'),
                    'role_id' => $secretaireRole->id,
                    'agency_id' => $agency->id,
                    'phone' => '+243998765432',
                    'is_active' => true,
                    'locale' => 'fr',
                ]
            );
        }

        // 5. Créer des clients de démonstration
        $client1 = Client::updateOrCreate(
            ['phone' => '+243812345678'],
            [
                'agency_id' => $agency->id,
                'name' => 'Jean-Marc Kabasele',
                'email' => 'jmk@gmail.com',
                'address' => 'Quartier Himbi, Goma',
            ]
        );

        $client2 = Client::updateOrCreate(
            ['phone' => '+243898765432'],
            [
                'agency_id' => $agency->id,
                'name' => 'Sarah Ndoki',
                'email' => 'sarah.ndoki@gmail.com',
                'address' => 'Quartier Kyeshero, Goma',
            ]
        );

        // 6. Créer des parcelles de démonstration (disponibles, réservées, vendues)
        Plot::updateOrCreate(
            ['reference' => 'PARC-KES-001'],
            [
                'agency_id' => $agency->id,
                'location' => 'Kyeshero, Lac Vert',
                'latitude' => -1.6885,
                'longitude' => 29.2155,
                'surface' => 350.00,
                'price' => 18000.00,
                'status' => 'disponible',
                'description' => 'Superbe parcelle avec vue panoramique sur le Lac Kivu. Idéal pour résidence ou villa de vacances.',
                'images' => [],
            ]
        );

        Plot::updateOrCreate(
            ['reference' => 'PARC-KES-002'],
            [
                'agency_id' => $agency->id,
                'location' => 'Kyeshero, Campus',
                'latitude' => -1.6854,
                'longitude' => 29.2187,
                'surface' => 250.00,
                'price' => 12000.00,
                'status' => 'disponible',
                'description' => 'Parcelle plane située à proximité immédiate de l\'Université. Excellente opportunité d\'investissement locatif.',
                'images' => [],
            ]
        );

        Plot::updateOrCreate(
            ['reference' => 'PARC-HIM-003'],
            [
                'agency_id' => $agency->id,
                'location' => 'Quartier Himbi 2',
                'latitude' => -1.6798,
                'longitude' => 29.2290,
                'surface' => 400.00,
                'price' => 25000.00,
                'status' => 'disponible',
                'description' => 'Terrain de premier choix dans un quartier résidentiel hautement sécurisé, entièrement viabilisé.',
                'images' => [],
            ]
        );
    }
}
