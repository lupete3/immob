<div class="space-y-6">
    <div class="flex flex-col xl:flex-row xl:items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800 dark:text-white">Suivi des créances</h1>
            <p class="text-sm text-slate-550 dark:text-slate-400">Situation des clients débiteurs, avec recherche, filtres et exports prêts pour le recouvrement.</p>
        </div>
        <a href="{{ $this->reportUrl }}" target="_blank" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold text-white shadow-sm hover:opacity-90" style="background-color: #0f766e;">
            Exporter la situation globale
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4">
            <span class="block text-[10px] uppercase font-bold text-slate-400">Débiteurs</span>
            <span class="block mt-1 text-xl font-black text-slate-800 dark:text-white tabular-nums">{{ number_format($debtorsCount, 0) }}</span>
        </div>
        <div class="rounded-xl border border-amber-200 dark:border-amber-900 bg-amber-50 dark:bg-amber-950/25 p-4">
            <span class="block text-[10px] uppercase font-bold text-amber-600">Total créances</span>
            <span class="block mt-1 text-lg font-black text-amber-700 dark:text-amber-300 break-words tabular-nums">{{ number_format($totalBalance, 2) }} USD</span>
        </div>
        <div class="rounded-xl border border-emerald-200 dark:border-emerald-900 bg-emerald-50 dark:bg-emerald-950/25 p-4">
            <span class="block text-[10px] uppercase font-bold text-emerald-600">Déjà encaissé</span>
            <span class="block mt-1 text-lg font-black text-emerald-700 dark:text-emerald-300 break-words tabular-nums">{{ number_format($totalPaid, 2) }} USD</span>
        </div>
        <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4">
            <span class="block text-[10px] uppercase font-bold text-slate-400">Valeur contrats</span>
            <span class="block mt-1 text-lg font-black text-slate-800 dark:text-white break-words tabular-nums">{{ number_format($totalSalePrice, 2) }} USD</span>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 space-y-3">
        <div class="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-6 gap-3">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Client, téléphone, parcelle..." class="md:col-span-2 text-xs px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:outline-none focus:ring-1 focus:ring-emerald-500">

            <select wire:model.live="statusFilter" class="text-xs px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                <option value="active">Toutes les créances</option>
                <option value="late">En retard</option>
                <option value="partial">Paiement partiel</option>
                <option value="no_payment">Aucun paiement</option>
            </select>

            <input wire:model.live.debounce.300ms="minBalance" type="number" min="0" placeholder="Solde min" class="text-xs px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            <input wire:model.live.debounce.300ms="maxBalance" type="number" min="0" placeholder="Solde max" class="text-xs px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:outline-none focus:ring-1 focus:ring-emerald-500">

            <select wire:model.live="sortBy" class="text-xs px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                <option value="balance_desc">Plus gros soldes</option>
                <option value="balance_asc">Petits soldes</option>
                <option value="client_asc">Client A-Z</option>
                <option value="oldest">Plus anciens</option>
                <option value="recent">Plus récents</option>
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <input wire:model.live="soldFrom" type="date" class="text-xs px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            <input wire:model.live="soldTo" type="date" class="text-xs px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:outline-none focus:ring-1 focus:ring-emerald-500">
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-950/40 border-b border-slate-200 dark:border-slate-800 text-slate-400 uppercase">
                        <th class="p-3">Client</th>
                        <th class="p-3">Parcelle</th>
                        <th class="p-3 text-right">Contrat</th>
                        <th class="p-3 text-right">Payé</th>
                        <th class="p-3 text-right">Solde</th>
                        <th class="p-3">Échéance</th>
                        <th class="p-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-850">
                    @forelse($sales as $sale)
                        @php
                            $nextInstalment = $sale->instalments
                                ->where('status', '!=', 'paye')
                                ->sortBy('due_date')
                                ->first();
                            $isLate = $nextInstalment && $nextInstalment->due_date->isPast();
                        @endphp
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-950/25">
                            <td class="p-3 min-w-[210px]">
                                <span class="block font-bold text-slate-800 dark:text-white">{{ $sale->client->name }}</span>
                                <span class="block text-slate-400">{{ $sale->client->phone ?: 'Téléphone non renseigné' }}</span>
                            </td>
                            <td class="p-3 min-w-[170px]">
                                <span class="block font-bold text-emerald-600">{{ $sale->plot->reference }}</span>
                                <span class="block text-slate-400">{{ $sale->plot->location }}</span>
                            </td>
                            <td class="p-3 text-right font-bold tabular-nums">{{ number_format($sale->sale_price, 2) }}</td>
                            <td class="p-3 text-right font-bold text-emerald-600 tabular-nums">{{ number_format($sale->amount_paid, 2) }}</td>
                            <td class="p-3 text-right font-black text-rose-600 tabular-nums min-w-[140px]">{{ number_format($sale->balance, 2) }} USD</td>
                            <td class="p-3 min-w-[150px]">
                                @if($nextInstalment)
                                    <span class="inline-flex px-2 py-1 rounded-lg text-[10px] font-bold {{ $isLate ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">
                                        {{ $nextInstalment->due_date->format('d/m/Y') }}
                                    </span>
                                @else
                                    <span class="text-slate-400">Aucune échéance</span>
                                @endif
                            </td>
                            <td class="p-3 text-right">
                                <a href="{{ route('receivables.client', $sale->client_id) }}" target="_blank" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg text-[10px] font-bold text-white hover:opacity-90" style="background-color: #0f766e;">
                                    Fiche client
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-slate-400">Aucune créance ne correspond aux filtres.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sales->hasPages())
            <div class="p-4 border-t border-slate-100 dark:border-slate-850">
                {{ $sales->links() }}
            </div>
        @endif
    </div>
</div>
