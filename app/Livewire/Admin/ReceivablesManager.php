<?php

namespace App\Livewire\Admin;

use App\Models\Sale;
use Livewire\Component;
use Livewire\WithPagination;

class ReceivablesManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = 'active';
    public string $minBalance = '';
    public string $maxBalance = '';
    public string $soldFrom = '';
    public string $soldTo = '';
    public string $sortBy = 'balance_desc';

    public function mount(): void
    {
        if (!auth()->user()->canManageFinances()) {
            abort(403, 'Accès créances non autorisé.');
        }
    }

    public function updating($name): void
    {
        if (in_array($name, ['search', 'statusFilter', 'minBalance', 'maxBalance', 'soldFrom', 'soldTo', 'sortBy'])) {
            $this->resetPage();
        }
    }

    public function getReportUrlProperty(): string
    {
        return route('receivables.report', array_filter([
            'search' => $this->search,
            'status' => $this->statusFilter,
            'min_balance' => $this->minBalance,
            'max_balance' => $this->maxBalance,
            'sold_from' => $this->soldFrom,
            'sold_to' => $this->soldTo,
            'sort' => $this->sortBy,
        ], fn ($value) => filled($value)));
    }

    private function receivablesQuery()
    {
        $query = Sale::where('sales.agency_id', auth()->user()->agency_id)
            ->where('sales.status', '!=', Sale::STATUS_ANNULEE)
            ->where('sales.balance', '>', 0)
            ->with(['client', 'plot', 'payments', 'instalments']);

        $query
            ->when($this->search, function ($q) {
                $q->where(function ($inner) {
                    $inner->whereHas('client', function ($client) {
                        $client->where('name', 'like', '%' . $this->search . '%')
                            ->orWhere('phone', 'like', '%' . $this->search . '%')
                            ->orWhere('email', 'like', '%' . $this->search . '%');
                    })->orWhereHas('plot', function ($plot) {
                        $plot->where('reference', 'like', '%' . $this->search . '%')
                            ->orWhere('location', 'like', '%' . $this->search . '%');
                    });
                });
            })
            ->when($this->statusFilter === 'late', function ($q) {
                $q->whereHas('instalments', function ($instalment) {
                    $instalment->where('status', 'en_retard')
                        ->orWhere(function ($late) {
                            $late->where('status', 'en_attente')->whereDate('due_date', '<', now()->toDateString());
                        });
                });
            })
            ->when($this->statusFilter === 'partial', fn ($q) => $q->where('sales.status', Sale::STATUS_PARTIELLE))
            ->when($this->statusFilter === 'no_payment', fn ($q) => $q->where('sales.amount_paid', '<=', 0))
            ->when($this->minBalance !== '', fn ($q) => $q->where('sales.balance', '>=', (float) $this->minBalance))
            ->when($this->maxBalance !== '', fn ($q) => $q->where('sales.balance', '<=', (float) $this->maxBalance))
            ->when($this->soldFrom, fn ($q) => $q->whereDate('sales.sold_at', '>=', $this->soldFrom))
            ->when($this->soldTo, fn ($q) => $q->whereDate('sales.sold_at', '<=', $this->soldTo));

        return match ($this->sortBy) {
            'balance_asc' => $query->orderBy('sales.balance'),
            'client_asc' => $query->join('clients', 'sales.client_id', '=', 'clients.id')
                ->select('sales.*')
                ->orderBy('clients.name'),
            'oldest' => $query->oldest('sales.sold_at'),
            'recent' => $query->latest('sales.sold_at'),
            default => $query->orderByDesc('sales.balance'),
        };
    }

    public function render()
    {
        $baseQuery = $this->receivablesQuery();
        $sales = (clone $baseQuery)->paginate(20);

        $totalBalance = (clone $baseQuery)->sum('sales.balance');
        $totalSalePrice = (clone $baseQuery)->sum('sales.sale_price');
        $totalPaid = (clone $baseQuery)->sum('sales.amount_paid');
        $debtorsCount = (clone $baseQuery)->count();

        return view('livewire.admin.receivables-manager', compact(
            'sales',
            'totalBalance',
            'totalSalePrice',
            'totalPaid',
            'debtorsCount'
        ));
    }
}
