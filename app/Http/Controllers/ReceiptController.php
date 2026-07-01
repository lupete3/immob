<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\FinancialTransaction;
use App\Models\Sale;
use App\Models\Plot;
use App\Models\Client;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReceiptController extends Controller
{
    /**
     * Génère et télécharge le reçu de versement de tranche en PDF.
     */
    public function downloadReceipt(int $paymentId)
    {
        $user = auth()->user();
        
        // Charger le paiement avec ses relations
        $payment = Payment::where('agency_id', $user->agency_id)
            ->with(['sale.plot', 'sale.client', 'user'])
            ->findOrFail($paymentId);

        $agency = $user->load('agency')->agency;

        // Données à passer à la vue PDF
        $data = [
            'payment' => $payment,
            'sale' => $payment->sale,
            'plot' => $payment->sale->plot,
            'client' => $payment->sale->client,
            'agency' => $agency,
            'currency' => $agency->currency ?: 'USD',
            'date' => now()->format('d/m/Y H:i'),
        ];

        // Rendu PDF avec DomPDF
        $pdf = Pdf::loadView('pdf.receipt', $data);

        return $pdf->download("recu_versement_{$payment->sale->plot->reference}_{$payment->id}.pdf");
    }

    /**
     * Génère et télécharge le rapport financier du mois en PDF.
     */
    public function downloadMonthlyReport(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->canManageFinances()) {
            abort(403, 'Accès financier non autorisé.');
        }

        $agency = $user->load('agency')->agency;
        $agencyId = $user->agency_id;

        $period = $request->string('period', 'month')->toString();
        $startDate = $request->date('start_date');
        $endDate = $request->date('end_date');

        $transactionsQuery = FinancialTransaction::where('agency_id', $agencyId)
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')->toString()))
            ->when($request->filled('source'), fn ($q) => $q->where('source', $request->string('source')->toString()))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->string('category')->toString()))
            ->when($request->filled('search'), fn ($q) => $q->where('description', 'like', '%' . $request->string('search')->toString() . '%'));

        [$periodLabel, $transactionsQuery] = match ($period) {
            'day' => [
                'jour du ' . now()->format('d/m/Y'),
                $transactionsQuery->whereDate('transaction_date', now()->toDateString()),
            ],
            'week' => [
                'semaine du ' . now()->startOfWeek()->format('d/m/Y') . ' au ' . now()->endOfWeek()->format('d/m/Y'),
                $transactionsQuery->whereBetween('transaction_date', [now()->startOfWeek(), now()->endOfWeek()]),
            ],
            'custom' => [
                'intervalle du ' . ($startDate?->format('d/m/Y') ?? 'début') . ' au ' . ($endDate?->format('d/m/Y') ?? 'fin'),
                $transactionsQuery
                    ->when($startDate, fn ($q) => $q->whereDate('transaction_date', '>=', $startDate))
                    ->when($endDate, fn ($q) => $q->whereDate('transaction_date', '<=', $endDate)),
            ],
            default => [
                now()->translatedFormat('F Y'),
                $transactionsQuery->whereMonth('transaction_date', now()->month)->whereYear('transaction_date', now()->year),
            ],
        };

        $transactions = $transactionsQuery
            ->oldest()
            ->get();

        // Calculs
        $totalIncomes = $transactions->where('type', 'credit')->sum('amount');
        $totalExpenses = $transactions->where('type', 'debit')->sum('amount');
        $netProfit = $totalIncomes - $totalExpenses;

        // Nombre de parcelles restantes, etc.
        $availablePlotsCount = Plot::where('agency_id', $agencyId)->disponible()->count();
        $totalStockValue = Plot::where('agency_id', $agencyId)->disponible()->sum('price');
        $totalReceivables = Sale::where('agency_id', $agencyId)->where('status', '!=', 'annulee')->sum('balance');

        $data = [
            'transactions' => $transactions,
            'agency' => $agency,
            'totalIncomes' => $totalIncomes,
            'totalExpenses' => $totalExpenses,
            'netProfit' => $netProfit,
            'availablePlotsCount' => $availablePlotsCount,
            'totalStockValue' => $totalStockValue,
            'totalReceivables' => $totalReceivables,
            'month' => $periodLabel,
            'currency' => $agency->currency ?: 'USD',
            'date' => now()->format('d/m/Y'),
        ];

        $pdf = Pdf::loadView('pdf.financial_report', $data);

        return $pdf->download("rapport_financier_" . now()->format('Y_m_d_His') . ".pdf");
    }

    public function downloadReceivablesReport(Request $request)
    {
        $user = auth()->user();

        if (!$user->canManageFinances()) {
            abort(403, 'Accès créances non autorisé.');
        }

        $agency = $user->load('agency')->agency;
        $sales = $this->receivablesQuery($request, $user->agency_id)
            ->with(['client', 'plot', 'payments', 'instalments'])
            ->get();

        $data = [
            'agency' => $agency,
            'sales' => $sales,
            'currency' => $agency->currency ?: 'USD',
            'date' => now()->format('d/m/Y H:i'),
            'totalBalance' => $sales->sum('balance'),
            'totalSalePrice' => $sales->sum('sale_price'),
            'totalPaid' => $sales->sum('amount_paid'),
        ];

        return Pdf::loadView('pdf.receivables_report', $data)
            ->download('situation_creances_' . now()->format('Y_m_d_His') . '.pdf');
    }

    public function downloadClientReceivableSheet(Client $client)
    {
        $user = auth()->user();

        if (!$user->canManageFinances() || $client->agency_id !== $user->agency_id) {
            abort(403, 'Accès fiche client non autorisé.');
        }

        $agency = $user->load('agency')->agency;
        $sales = Sale::where('agency_id', $user->agency_id)
            ->where('client_id', $client->id)
            ->where('status', '!=', Sale::STATUS_ANNULEE)
            ->with(['plot', 'payments.user', 'instalments'])
            ->latest('sold_at')
            ->get();

        $data = [
            'agency' => $agency,
            'client' => $client,
            'sales' => $sales,
            'currency' => $agency->currency ?: 'USD',
            'date' => now()->format('d/m/Y H:i'),
            'totalBalance' => $sales->sum('balance'),
            'totalSalePrice' => $sales->sum('sale_price'),
            'totalPaid' => $sales->sum('amount_paid'),
        ];

        return Pdf::loadView('pdf.client_receivable_sheet', $data)
            ->download('fiche_client_' . str($client->name)->slug('_') . '_' . now()->format('Y_m_d') . '.pdf');
    }

    private function receivablesQuery(Request $request, int $agencyId)
    {
        $query = Sale::where('sales.agency_id', $agencyId)
            ->where('sales.status', '!=', Sale::STATUS_ANNULEE)
            ->where('sales.balance', '>', 0);

        $query
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->string('search')->toString();
                $q->where(function ($inner) use ($search) {
                    $inner->whereHas('client', function ($client) use ($search) {
                        $client->where('name', 'like', '%' . $search . '%')
                            ->orWhere('phone', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    })->orWhereHas('plot', function ($plot) use ($search) {
                        $plot->where('reference', 'like', '%' . $search . '%')
                            ->orWhere('location', 'like', '%' . $search . '%');
                    });
                });
            })
            ->when($request->string('status')->toString() === 'late', function ($q) {
                $q->whereHas('instalments', function ($instalment) {
                    $instalment->where('status', 'en_retard')
                        ->orWhere(function ($late) {
                            $late->where('status', 'en_attente')->whereDate('due_date', '<', now()->toDateString());
                        });
                });
            })
            ->when($request->string('status')->toString() === 'partial', fn ($q) => $q->where('sales.status', Sale::STATUS_PARTIELLE))
            ->when($request->string('status')->toString() === 'no_payment', fn ($q) => $q->where('sales.amount_paid', '<=', 0))
            ->when($request->filled('min_balance'), fn ($q) => $q->where('sales.balance', '>=', (float) $request->input('min_balance')))
            ->when($request->filled('max_balance'), fn ($q) => $q->where('sales.balance', '<=', (float) $request->input('max_balance')))
            ->when($request->filled('sold_from'), fn ($q) => $q->whereDate('sales.sold_at', '>=', $request->date('sold_from')))
            ->when($request->filled('sold_to'), fn ($q) => $q->whereDate('sales.sold_at', '<=', $request->date('sold_to')));

        return match ($request->string('sort')->toString()) {
            'balance_asc' => $query->orderBy('sales.balance'),
            'client_asc' => $query->join('clients', 'sales.client_id', '=', 'clients.id')
                ->select('sales.*')
                ->orderBy('clients.name'),
            'oldest' => $query->oldest('sales.sold_at'),
            'recent' => $query->latest('sales.sold_at'),
            default => $query->orderByDesc('sales.balance'),
        };
    }
}
