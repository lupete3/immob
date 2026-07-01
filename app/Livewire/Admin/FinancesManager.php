<?php

namespace App\Livewire\Admin;

use App\Models\Plot;
use App\Models\Sale;
use App\Models\Payment;
use App\Models\FinancialTransaction;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class FinancesManager extends Component
{
    use WithPagination;

    // Filtres liste transactions
    public string $filterType = '';
    public string $filterSource = '';
    public string $filterCategory = '';
    public string $searchDescription = '';
    public string $filterPeriod = 'month';
    public string $filterStartDate = '';
    public string $filterEndDate = '';
    public string $searchReceivable = '';

    // Saisie transaction générale (charges, charges salaires, etc.)
    public string $type = 'debit'; // Débit par défaut car les crédits viennent souvent des ventes
    public string $category = 'charge_personnel'; // charge_personnel, charges, investissement, dette, autre_depense
    public string $source = 'caisse';
    public string $amount = '';
    public string $description = '';

    // Enregistrement d'un versement sur créance (vente partielle)
    public ?int $selectedSaleId = null;
    public string $pay_amount = '';
    public string $pay_method = 'caisse';
    public string $pay_reference = '';
    public string $pay_notes = '';

    // Modales
    public bool $showTransactionModal = false;
    public bool $showPaymentModal = false;

    protected array $rules = [
        // Règles transaction
        'type' => 'required|in:credit,debit',
        'category' => 'required|string|max:50',
        'source' => 'required|in:caisse,banque',
        'amount' => 'required|numeric|min:0.01',
        'description' => 'required|string|max:500',
    ];

    public function mount()
    {
        // Sécurité : Seul le propriétaire ou comptable peut gérer les finances
        if (!auth()->user()->canManageFinances()) {
            abort(403, 'Accès financier non autorisé.');
        }
    }

    public function updating($name)
    {
        if (in_array($name, ['filterType', 'filterSource', 'filterCategory', 'searchDescription', 'filterPeriod', 'filterStartDate', 'filterEndDate'])) {
            $this->resetPage();
        }

        if ($name === 'searchReceivable') {
            $this->resetPage('receivables_page');
        }
    }

    public function openTransactionModal()
    {
        $this->resetForm();
        $this->showTransactionModal = true;
    }

    public function saveTransaction()
    {
        $this->validate();

        FinancialTransaction::create([
            'agency_id' => auth()->user()->agency_id,
            'user_id' => auth()->id(),
            'type' => $this->type,
            'category' => $this->category,
            'source' => $this->source,
            'amount' => $this->amount,
            'description' => $this->description,
            'transaction_date' => now(),
        ]);

        session()->flash('success', 'La transaction financière a été enregistrée.');
        $this->showTransactionModal = false;
        $this->resetForm();
    }

    public function openPaymentModal(int $saleId)
    {
        $this->resetForm();
        $this->selectedSaleId = $saleId;
        $sale = Sale::where('agency_id', auth()->user()->agency_id)->findOrFail($saleId);
        
        $this->pay_amount = (string) $sale->balance; // Remplir par défaut avec tout le solde restant
        $this->showPaymentModal = true;
    }

    /**
     * Enregistre un versement de tranche pour un client débiteur.
     */
    public function savePayment()
    {
        $this->validate([
            'pay_amount' => 'required|numeric|min:0.01',
            'pay_method' => 'required|string|max:50',
            'pay_reference' => 'nullable|string|max:100',
            'pay_notes' => 'nullable|string|max:500',
        ]);

        $sale = Sale::where('agency_id', auth()->user()->agency_id)->findOrFail($this->selectedSaleId);
        $amountToPay = (float) $this->pay_amount;

        if ($amountToPay > (float) $sale->balance) {
            $this->addError('pay_amount', 'Le montant saisi dépasse le solde restant de la créance (' . number_format($sale->balance, 2) . ' USD).');
            return;
        }

        DB::transaction(function () use ($sale, $amountToPay) {
            
            // 1. Créer le versement
            $payment = Payment::create([
                'agency_id' => auth()->user()->agency_id,
                'sale_id' => $sale->id,
                'user_id' => auth()->id(),
                'amount' => $amountToPay,
                'payment_date' => now(),
                'payment_method' => $this->pay_method,
                'reference_number' => $this->pay_reference ?: null,
                'notes' => $this->pay_notes ?: 'Versement partiel créance.',
            ]);

            // Si le solde est totalement réglé, on passe le statut de la parcelle à vendue
            $sale->refresh();
            if ($sale->balance <= 0) {
                $sale->plot->update(['status' => Plot::STATUS_VENDUE]);
            }
        });

        session()->flash('success', 'Le versement a été enregistré avec succès.');
        $this->showPaymentModal = false;
        
        // Rediriger ou actualiser pour permettre l'accès au reçu
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset([
            'type', 'category', 'source', 'amount', 'description', 
            'selectedSaleId', 'pay_amount', 'pay_method', 'pay_reference', 'pay_notes'
        ]);
        $this->resetValidation();
    }

    public function closeModals()
    {
        $this->showTransactionModal = false;
        $this->showPaymentModal = false;
        $this->resetForm();
    }

    public function getReportUrlProperty(): string
    {
        return route('receipt.monthly-report', array_filter([
            'period' => $this->filterPeriod,
            'start_date' => $this->filterPeriod === 'custom' ? $this->filterStartDate : null,
            'end_date' => $this->filterPeriod === 'custom' ? $this->filterEndDate : null,
            'type' => $this->filterType,
            'source' => $this->filterSource,
            'category' => $this->filterCategory,
            'search' => $this->searchDescription,
        ], fn ($value) => filled($value)));
    }

    private function applyPeriodFilter($query)
    {
        return match ($this->filterPeriod) {
            'day' => $query->whereDate('transaction_date', now()->toDateString()),
            'week' => $query->whereBetween('transaction_date', [now()->startOfWeek(), now()->endOfWeek()]),
            'custom' => $query
                ->when($this->filterStartDate, fn ($q) => $q->whereDate('transaction_date', '>=', $this->filterStartDate))
                ->when($this->filterEndDate, fn ($q) => $q->whereDate('transaction_date', '<=', $this->filterEndDate)),
            default => $query->whereMonth('transaction_date', now()->month)->whereYear('transaction_date', now()->year),
        };
    }

    public function render()
    {
        $agencyId = auth()->user()->agency_id;

        // 1. Liste des transactions financières avec pagination et filtres
        $transactionsQuery = FinancialTransaction::where('agency_id', $agencyId)
            ->when($this->filterType, fn($q) => $q->where('type', $this->filterType))
            ->when($this->filterSource, fn($q) => $q->where('source', $this->filterSource))
            ->when($this->filterCategory, fn($q) => $q->where('category', $this->filterCategory))
            ->when($this->searchDescription, fn($q) => $q->where('description', 'like', '%' . $this->searchDescription . '%'));

        $transactions = $this->applyPeriodFilter($transactionsQuery)
            ->latest()
            ->paginate(10, ['*'], 'trans_page');

        // 2. Liste des créances actives (ventes non soldées, non annulées)
        $receivables = Sale::where('agency_id', $agencyId)
            ->where('status', Sale::STATUS_PARTIELLE)
            ->with(['plot', 'client'])
            ->when($this->searchReceivable, function ($query) {
                $query->where(function ($q) {
                    $q->whereHas('client', fn ($client) => $client->where('name', 'like', '%' . $this->searchReceivable . '%'))
                        ->orWhereHas('plot', fn ($plot) => $plot->where('reference', 'like', '%' . $this->searchReceivable . '%'));
                });
            })
            ->latest()
            ->paginate(12, ['*'], 'receivables_page');

        // 3. Calculs des Soldes Généraux (Actifs / Passifs / Créances)
        // A. Caisse & Banque
        $cashBalance = FinancialTransaction::where('agency_id', $agencyId)->caisse()->credit()->sum('amount') - 
                       FinancialTransaction::where('agency_id', $agencyId)->caisse()->debit()->sum('amount');

        $bankBalance = FinancialTransaction::where('agency_id', $agencyId)->banque()->credit()->sum('amount') - 
                       FinancialTransaction::where('agency_id', $agencyId)->banque()->debit()->sum('amount');

        // B. Valeur stock restant
        $stockValue = Plot::where('agency_id', $agencyId)->disponible()->sum('price');

        // C. Créances totales en attente
        $totalReceivables = Sale::where('agency_id', $agencyId)->where('status', '!=', 'annulee')->sum('balance');

        return view('livewire.admin.finances-manager', compact(
            'transactions', 
            'receivables', 
            'cashBalance', 
            'bankBalance', 
            'stockValue', 
            'totalReceivables'
        ));
    }
}
