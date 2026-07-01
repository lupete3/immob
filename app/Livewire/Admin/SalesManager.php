<?php

namespace App\Livewire\Admin;

use App\Models\Plot;
use App\Models\Client;
use App\Models\Sale;
use App\Models\Payment;
use App\Models\Instalment;
use App\Models\FinancialTransaction;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class SalesManager extends Component
{
    use WithPagination;

    // Filtres
    public string $search = '';
    public string $filterStatus = '';

    // Champs du formulaire de vente
    public ?int $plot_id = null;
    public ?int $client_id = null;
    public string $sale_price = '';
    public string $amount_paid = '0';
    public string $payment_method = 'caisse';
    public string $reference_number = '';
    public bool $is_partial = false;
    
    // Échéances si paiement partiel
    public int $instalments_count = 2;
    public string $instalments_frequency = 'mensuel'; // mensuel, bimensuel
    public array $custom_instalments = []; // Stocke les échéances générées temporairement

    // Modales
    public bool $showFormModal = false;
    public bool $showCancelModal = false;
    public ?int $saleIdToCancel = null;

    protected array $rules = [
        'plot_id' => 'required|exists:plots,id',
        'client_id' => 'required|exists:clients,id',
        'sale_price' => 'required|numeric|min:0',
        'amount_paid' => 'required|numeric|min:0',
        'payment_method' => 'required|string|max:50',
        'reference_number' => 'nullable|string|max:100',
        'is_partial' => 'boolean',
        'instalments_count' => 'required_if:is_partial,true|integer|min:1|max:12',
    ];

    public function updatedPlotId($id)
    {
        if ($id) {
            $plot = Plot::where('agency_id', auth()->user()->agency_id)->find($id);
            if ($plot) {
                $this->sale_price = (string) $plot->price;
                $this->amount_paid = (string) $plot->price;
                $this->is_partial = false;
                $this->generateInstalments();
            }
        }
    }

    public function updatedIsPartial($value)
    {
        if (!$value) {
            $this->amount_paid = $this->sale_price;
        } else {
            // Acompte par défaut = 50% du prix de vente
            $this->amount_paid = (string) ((float)$this->sale_price / 2);
        }
        $this->generateInstalments();
    }

    public function updatedAmountPaid()
    {
        $this->generateInstalments();
    }

    public function updatedInstalmentsCount()
    {
        $this->generateInstalments();
    }

    public function updatedInstalmentsFrequency()
    {
        $this->generateInstalments();
    }

    /**
     * Génère dynamiquement les dates et montants des échéances selon le solde restant.
     */
    public function generateInstalments()
    {
        $price = (float) $this->sale_price;
        $paid = (float) $this->amount_paid;
        $balance = $price - $paid;

        if ($balance <= 0 || !$this->is_partial) {
            $this->custom_instalments = [];
            return;
        }

        $this->custom_instalments = [];
        $due_per_instalment = round($balance / $this->instalments_count, 2);

        for ($i = 1; $i <= $this->instalments_count; $i++) {
            $months_to_add = $this->instalments_frequency === 'mensuel' ? $i : ($i * 0.5);
            $due_date = now()->addMonths($months_to_add)->format('Y-m-d');
            
            $this->custom_instalments[] = [
                'due_amount' => $due_per_instalment,
                'due_date' => $due_date,
            ];
        }
    }

    public function createSale()
    {
        $this->resetForm();
        $this->showFormModal = true;
    }

    public function saveSale()
    {
        $this->validate();

        $price = (float) $this->sale_price;
        $paid = (float) $this->amount_paid;
        $balance = max(0.00, $price - $paid);

        // Validations métiers
        if ($paid > $price) {
            $this->addError('amount_paid', 'L\'acompte initial ne peut pas dépasser le prix de vente.');
            return;
        }

        if ($this->is_partial && $paid == $price) {
            $this->addError('is_partial', 'Une vente partielle doit comporter un solde restant supérieur à 0.');
            return;
        }

        // Exécution de la transaction sécurisée et atomique
        DB::transaction(function () use ($price, $paid, $balance) {
            
            // 1. Créer l'enregistrement de vente
            $sale = Sale::create([
                'agency_id' => auth()->user()->agency_id,
                'plot_id' => $this->plot_id,
                'client_id' => $this->client_id,
                'user_id' => auth()->id(),
                'sale_price' => $price,
                'amount_paid' => $paid,
                'balance' => $balance,
                'status' => $balance <= 0 ? Sale::STATUS_COMPLETE : Sale::STATUS_PARTIELLE,
                'sold_at' => now(),
            ]);

            // 2. Mettre à jour le statut de la parcelle
            $plot = Plot::findOrFail($this->plot_id);
            // Si la vente est partielle, la parcelle est 'reservee'. Si complete, elle est 'vendue'.
            $plot->update([
                'status' => $balance <= 0 ? Plot::STATUS_VENDUE : Plot::STATUS_RESERVEE,
            ]);

            // 3. Si un acompte a été versé, créer le versement et l'écriture comptable
            if ($paid > 0) {
                $payment = Payment::create([
                    'agency_id' => auth()->user()->agency_id,
                    'sale_id' => $sale->id,
                    'user_id' => auth()->id(),
                    'amount' => $paid,
                    'payment_date' => now(),
                    'payment_method' => $this->payment_method,
                    'reference_number' => $this->reference_number ?: null,
                    'notes' => 'Acompte initial de vente.',
                ]);
            }

            // 4. Si c'est une vente partielle, créer l'échéancier
            if ($this->is_partial && !empty($this->custom_instalments)) {
                foreach ($this->custom_instalments as $inst) {
                    Instalment::create([
                        'sale_id' => $sale->id,
                        'due_amount' => $inst['due_amount'],
                        'due_date' => $inst['due_date'],
                        'status' => Instalment::STATUS_EN_ATTENTE,
                    ]);
                }
            }
        });

        session()->flash('success', 'La vente a été enregistrée avec succès.');
        $this->showFormModal = false;
        $this->resetForm();
    }

    public function confirmCancel(int $id)
    {
        // Seul le propriétaire (Admin) peut annuler une vente
        if (!auth()->user()->isProprietaire()) {
            session()->flash('error', 'Action non autorisée. Seul le propriétaire peut annuler une vente.');
            return;
        }

        $this->saleIdToCancel = $id;
        $this->showCancelModal = true;
    }

    /**
     * Annule une vente et remet la parcelle à disponible.
     * Cette action conserve l'historique mais libère le terrain.
     */
    public function cancelSale()
    {
        if ($this->saleIdToCancel) {
            DB::transaction(function () {
                $sale = Sale::where('agency_id', auth()->user()->agency_id)->findOrFail($this->saleIdToCancel);
                
                // Mettre à jour le statut de la vente
                $sale->update(['status' => Sale::STATUS_ANNULEE]);

                // Remettre la parcelle à disponible
                $sale->plot->update(['status' => Plot::STATUS_DISPONIBLE]);

                // Enregistrer une transaction comptable de débit inverse si nécessaire
                // Pour simplifier, on marque simplement la vente comme annulée.
            });

            session()->flash('success', 'La vente a été annulée. La parcelle est à nouveau disponible.');
        }

        $this->showCancelModal = false;
        $this->saleIdToCancel = null;
    }

    public function resetForm()
    {
        $this->reset([
            'plot_id', 'client_id', 'sale_price', 'amount_paid', 
            'payment_method', 'reference_number', 'is_partial', 
            'instalments_count', 'instalments_frequency', 'custom_instalments', 'saleIdToCancel'
        ]);
        $this->resetValidation();
    }

    public function render()
    {
        $sales = Sale::where('agency_id', auth()->user()->agency_id)
            ->with(['plot', 'client', 'user'])
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
            ->when($this->search, function ($q) {
                $q->whereHas('plot', fn($p) => $p->where('reference', 'like', '%' . $this->search . '%'))
                  ->orWhereHas('client', fn($c) => $c->where('name', 'like', '%' . $this->search . '%'));
            })
            ->latest()
            ->paginate(10);

        // Parcelles disponibles pour la vente
        $availablePlots = Plot::where('agency_id', auth()->user()->agency_id)
            ->disponible()
            ->get();

        // Liste des clients
        $clients = Client::where('agency_id', auth()->user()->agency_id)->orderBy('name')->get();

        return view('livewire.admin.sales-manager', compact('sales', 'availablePlots', 'clients'));
    }
}
