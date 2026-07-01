<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\Client;
use App\Models\Plot;
use App\Models\Sale;
use App\Models\Payment;
use App\Models\FinancialTransaction;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgencyFinancesTest extends TestCase
{
    use RefreshDatabase;

    private Agency $agency;
    private User $director;
    private User $assistant;
    private Client $client;
    private Plot $plot;

    protected function setUp(): void
    {
        parent::setUp();

        // Créer les rôles de base
        $directorRole = Role::firstOrCreate(['slug' => 'directeur'], ['name' => 'Directeur', 'permissions' => Role::getPermissionsFor('directeur')]);
        $assistantRole = Role::firstOrCreate(['slug' => 'assistant'], ['name' => 'Assistant', 'permissions' => ['dashboard']]);

        // Créer l'agence
        $this->agency = Agency::create([
            'name' => 'Mon Agence Immo',
            'phone' => '+243999999999',
            'email' => 'contact@immo.com',
            'address' => 'Goma, RDC',
            'subscription_status' => 'active',
            'currency' => 'USD',
        ]);

        // Créer les utilisateurs
        $this->director = User::create([
            'name' => 'Directeur Immo',
            'email' => 'directeur@immo.com',
            'password' => bcrypt('password'),
            'role_id' => $directorRole->id,
            'agency_id' => $this->agency->id,
            'is_active' => true,
        ]);

        $this->assistant = User::create([
            'name' => 'Assistant Immo',
            'email' => 'assistant@immo.com',
            'password' => bcrypt('password'),
            'role_id' => $assistantRole->id,
            'agency_id' => $this->agency->id,
            'is_active' => true,
        ]);

        // Créer le client
        $this->client = Client::create([
            'agency_id' => $this->agency->id,
            'name' => 'Jean Aquéreur',
            'phone' => '+243888888888',
            'email' => 'jean@client.com',
            'address' => 'Goma',
        ]);

        // Créer la parcelle
        $this->plot = Plot::create([
            'agency_id' => $this->agency->id,
            'reference' => 'PARCELLE-TEST-123',
            'location' => 'Karisimbi, Goma',
            'surface' => 300,
            'price' => 15000,
            'status' => 'disponible',
        ]);
    }

    public function test_sale_creation_and_payment_updates_balance(): void
    {
        // 1. Créer une vente
        $sale = Sale::create([
            'agency_id' => $this->agency->id,
            'client_id' => $this->client->id,
            'plot_id' => $this->plot->id,
            'sale_price' => 15000,
            'amount_paid' => 0,
            'balance' => 15000,
            'sale_date' => now(),
            'status' => 'en_cours',
        ]);

        $this->assertEquals(15000, $sale->balance);
        $this->assertEquals(0, $sale->amount_paid);

        // 2. Créer un paiement de tranche de 5000 USD
        $payment = Payment::create([
            'agency_id' => $this->agency->id,
            'sale_id' => $sale->id,
            'amount' => 5000,
            'payment_date' => now(),
            'payment_method' => 'cash',
            'user_id' => $this->director->id,
        ]);

        // Rafraîchir la vente depuis la BDD
        $sale->refresh();

        // Le montant payé doit être de 5000, et le solde de 10000
        $this->assertEquals(5000, $sale->amount_paid);
        $this->assertEquals(10000, $sale->balance);

        // Une transaction financière de crédit doit avoir été générée automatiquement par l'Observer/Event
        $tx = FinancialTransaction::where('agency_id', $this->agency->id)
            ->where('type', 'credit')
            ->where('amount', 5000)
            ->first();

        $this->assertNotNull($tx);
        $this->assertStringContainsString('PARCELLE-TEST-123', $tx->description);
    }

    public function test_only_finance_managers_can_access_finances(): void
    {
        // L'assistant ne peut pas voir ou accéder aux finances
        $this->assertFalse($this->assistant->canManageFinances());

        // Le directeur peut accéder aux finances
        $this->assertTrue($this->director->canManageFinances());
    }
}
