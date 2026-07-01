<div class="space-y-6">

    <!-- Flash message -->
    @if (session()->has('success'))
        <div class="p-4 mb-4 rounded-xl bg-emerald-500/10 border border-emerald-500/25 text-emerald-600 dark:text-emerald-400 text-sm font-semibold flex items-center gap-3">
            <span>✅</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="p-4 mb-4 rounded-xl bg-red-500/10 border border-red-500/25 text-red-600 dark:text-red-400 text-sm font-semibold flex items-center gap-3">
            <span>❌</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800 dark:text-white">💰 Comptabilité & Gestion Financière</h1>
            <p class="text-sm text-slate-550 dark:text-slate-400">Suivez les actifs, encaissez les créances des parcelles et enregistrez vos charges d'exploitation.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.receivables') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-emerald-200 dark:border-emerald-900 text-emerald-700 dark:text-emerald-300 text-sm font-bold hover:bg-emerald-50 dark:hover:bg-emerald-950/30 transition-all duration-150">
                Suivi des créances
            </a>
            <button wire:click="openTransactionModal" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-rose-500 to-red-650 text-white text-sm font-bold shadow-md hover:shadow-rose-500/20 hover:scale-[1.01] transition-all duration-150 cursor-pointer">
                💸 Saisir Dépense / Charge
            </button>
        </div>
    </div>

    <!-- Financial Metrics Dashboard (Actifs vs Créances vs Valeur Stock) -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        
        <!-- Solde Caisse -->
        <div class="bg-gradient-to-br from-emerald-500/10 to-teal-500/5 border border-emerald-500/10 rounded-2xl p-5 shadow-xs">
            <span class="block text-xs font-bold text-slate-400 uppercase mb-1">💵 Solde en Caisse</span>
            <span class="block text-xl sm:text-2xl font-black text-emerald-600 dark:text-emerald-450 tracking-tight break-words tabular-nums leading-tight">
                {{ number_format($cashBalance, 2) }} <span class="text-xs">USD</span>
            </span>
            <span class="block text-[9px] text-slate-400 mt-1">Disponibilité immédiate</span>
        </div>

        <!-- Solde Banque -->
        <div class="bg-gradient-to-br from-indigo-500/10 to-blue-500/5 border border-indigo-500/10 rounded-2xl p-5 shadow-xs">
            <span class="block text-xs font-bold text-slate-400 uppercase mb-1">🏦 Solde en Banque</span>
            <span class="block text-xl sm:text-2xl font-black text-indigo-600 dark:text-indigo-450 tracking-tight break-words tabular-nums leading-tight">
                {{ number_format($bankBalance, 2) }} <span class="text-xs">USD</span>
            </span>
            <span class="block text-[9px] text-slate-400 mt-1">Titres & Comptes bancaires</span>
        </div>

        <!-- Valeur Stock Restant -->
        <div class="bg-gradient-to-br from-slate-500/10 to-slate-650/5 border border-slate-300/20 dark:border-slate-800 rounded-2xl p-5 shadow-xs">
            <span class="block text-xs font-bold text-slate-400 uppercase mb-1">🏞️ Valeur Stock Restant</span>
            <span class="block text-xl sm:text-2xl font-black text-slate-700 dark:text-slate-200 tracking-tight break-words tabular-nums leading-tight">
                {{ number_format($stockValue, 2) }} <span class="text-xs">USD</span>
            </span>
            <span class="block text-[9px] text-slate-400 mt-1">Valeur des parcelles libres</span>
        </div>

        <!-- Créances Totales -->
        <div class="bg-gradient-to-br from-amber-500/10 to-orange-500/5 border border-amber-500/10 rounded-2xl p-5 shadow-xs">
            <span class="block text-xs font-bold text-slate-400 uppercase mb-1">💼 Créances Clientèle</span>
            <span class="block text-xl sm:text-2xl font-black text-amber-600 dark:text-amber-450 tracking-tight break-words tabular-nums leading-tight">
                {{ number_format($totalReceivables, 2) }} <span class="text-xs">USD</span>
            </span>
            <span class="block text-[9px] text-slate-400 mt-1">Montants restants à recouvrir</span>
        </div>

    </div>

    <!-- Main Content Section: Dynamic Recouvrement (Left) & Bookkeeping Log (Right) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left: Créances & Recouvrement (1 Col) -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 shadow-xs space-y-4">
                <div class="border-b border-slate-100 dark:border-slate-850 pb-3">
                    <h3 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                        🎯 Recouvrement des Créances
                    </h3>
                    <p class="text-xs text-slate-400">Liste des clients ayant un solde restant sur leur contrat.</p>
                </div>

                <input wire:model.live.debounce.300ms="searchReceivable" type="text" placeholder="Rechercher client ou parcelle..." class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:outline-none focus:ring-1 focus:ring-emerald-500">

                <div class="space-y-3 max-h-[560px] overflow-y-auto pr-1">
                    @forelse($receivables as $rec)
                        <div class="p-4 bg-slate-50 dark:bg-slate-950 border border-slate-200/50 dark:border-slate-850 rounded-2xl flex flex-col justify-between gap-3 text-sm">
                            <div class="min-w-0">
                                <span class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest">{{ $rec->plot->reference }}</span>
                                <h4 class="font-bold text-slate-800 dark:text-white truncate" title="{{ $rec->client->name }}">{{ $rec->client->name }}</h4>
                                <span class="text-xs text-slate-400">Prix contrat : {{ number_format($rec->sale_price, 0) }} USD</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-[minmax(0,1fr)_auto] gap-3 items-center border-t border-slate-150 dark:border-slate-850 pt-2 text-xs">
                                <div class="min-w-0">
                                    <span class="block text-slate-400">Solde Restant :</span>
                                    <span class="block font-extrabold text-rose-500 text-sm break-words tabular-nums leading-tight">{{ number_format($rec->balance, 2) }} USD</span>
                                </div>
                                <button wire:click="openPaymentModal({{ $rec->id }})" style="background-color: #059669; color: #ffffff;" class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl border border-emerald-700 font-bold shadow-sm transition-all duration-150 cursor-pointer whitespace-nowrap hover:opacity-90">
                                    💰 Encaisser tranche
                                </button>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-center text-slate-400 py-6">Aucune créance active. Tous les clients sont en règle !</p>
                    @endforelse
                </div>

                @if($receivables->hasPages())
                    <div class="pt-3 border-t border-slate-100 dark:border-slate-850">
                        {{ $receivables->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Right: Bookkeeping Log (2 Cols) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 shadow-xs space-y-4">
                
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 dark:border-slate-850 pb-3">
                    <div>
                        <h3 class="font-bold text-slate-800 dark:text-white">📜 Journal des Flux Financiers</h3>
                        <p class="text-xs text-slate-400">Historique des entrées (crédits) et des dépenses (débits).</p>
                    </div>
                    
                    <!-- PDF Report Button -->
                    <a href="{{ $this->reportUrl }}" target="_blank" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl border border-slate-250 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-850 text-xs font-bold transition-colors">
                        📄 Exporter PDF filtré
                    </a>
                </div>

                <!-- Livewire Filter Controls -->
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3">
                    <select wire:model.live="filterPeriod" class="text-xs px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        <option value="day">Aujourd'hui</option>
                        <option value="week">Cette semaine</option>
                        <option value="month">Ce mois</option>
                        <option value="custom">Intervalle</option>
                    </select>

                    <select wire:model.live="filterType" class="text-xs px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        <option value="">Tous les flux</option>
                        <option value="credit">Recettes (Crédit)</option>
                        <option value="debit">Dépenses (Débit)</option>
                    </select>
                    
                    <select wire:model.live="filterSource" class="text-xs px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        <option value="">Tous les comptes</option>
                        <option value="caisse">💵 Caisse</option>
                        <option value="banque">🏦 Banque</option>
                    </select>

                    <select wire:model.live="filterCategory" class="text-xs px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        <option value="">Toutes les catégories</option>
                        <option value="vente_parcelle">Vente parcelle</option>
                        <option value="charge_personnel">Salaires / Commissions</option>
                        <option value="loyer">Loyer / Fonctionnement</option>
                        <option value="investissement">Investissement</option>
                        <option value="dette">Dette</option>
                        <option value="autre_depense">Autre dépense</option>
                    </select>

                    <input wire:model.live.debounce.300ms="searchDescription" type="text" placeholder="Filtrer par libellé..." class="sm:col-span-2 xl:col-span-4 text-xs px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                </div>

                @if($filterPeriod === 'custom')
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input wire:model.live="filterStartDate" type="date" class="text-xs px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        <input wire:model.live="filterEndDate" type="date" class="text-xs px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    </div>
                @endif

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-950/30 text-slate-400 font-bold uppercase tracking-wider">
                                <th class="p-3">Date</th>
                                <th class="p-3">Libellé / Description</th>
                                <th class="p-3">Compte</th>
                                <th class="p-3">Catégorie</th>
                                <th class="p-3 text-right">Montant</th>
                                <th class="p-3 text-right">Reçu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-850">
                            @forelse($transactions as $tx)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-950/20">
                                    <td class="p-3 font-semibold text-slate-450">{{ $tx->transaction_date->format('d/m/Y') }}</td>
                                    <td class="p-3 font-bold text-slate-800 dark:text-slate-200 leading-relaxed">{{ $tx->description }}</td>
                                    <td class="p-3 capitalize font-semibold text-slate-500"><span class="px-2 py-0.5 rounded-lg bg-slate-100 dark:bg-slate-800 text-[10px]">{{ $tx->source }}</span></td>
                                    <td class="p-3 text-slate-400 font-semibold">{{ ucfirst(str_replace('_', ' ', $tx->category)) }}</td>
                                    <td class="p-3 font-extrabold text-right text-sm break-words tabular-nums min-w-[140px] {{ $tx->type === 'credit' ? 'text-emerald-600' : 'text-rose-500' }}">
                                        {{ $tx->type === 'credit' ? '+' : '-' }}{{ number_format($tx->amount, 2) }} USD
                                    </td>
                                    <td class="p-3 text-right">
                                        @if($tx->payment_id)
                                            <a href="{{ route('receipt.payment', $tx->payment_id) }}" target="_blank" class="inline-flex px-2 py-1 rounded bg-emerald-500/10 hover:bg-emerald-550 hover:text-white text-emerald-600 text-[9px] font-bold transition-all cursor-pointer">
                                                🖨️ Reçu PDF
                                            </a>
                                        @else
                                            <span class="text-slate-350 dark:text-slate-650">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-6 text-center text-slate-400">Aucun flux financier enregistré.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($transactions->hasPages())
                    <div class="pt-4 border-t border-slate-100 dark:border-slate-850">
                        {{ $transactions->links() }}
                    </div>
                @endif

            </div>
        </div>

    </div>

    <!-- Modale de Saisie Dépense / Charge -->
    @if($showTransactionModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl w-full max-w-md overflow-hidden shadow-2xl animate-in fade-in zoom-in-95 duration-150 flex flex-col">
                
                <div class="p-6 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-white">💸 Saisir une Charge / Dépense</h3>
                    <button wire:click="closeModals" class="text-slate-450 hover:text-slate-650 cursor-pointer text-xl">✕</button>
                </div>

                <div class="p-6 space-y-4">
                    
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Compte source -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Compte à débiter</label>
                            <select wire:model="source" class="w-full text-sm px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                                <option value="caisse">💵 Caisse (espèces)</option>
                                <option value="banque">🏦 Banque (virement, bordereau)</option>
                            </select>
                        </div>

                        <!-- Catégorie charge -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Catégorie</label>
                            <select wire:model="category" class="w-full text-sm px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                                <option value="charge_personnel">Salaires / Commissions</option>
                                <option value="loyer">Loyer / Fonctionnement</option>
                                <option value="investissement">Achat Foncier / Investissement</option>
                                <option value="dette">Règlement de dette</option>
                                <option value="autre_depense">Autre charge d'exploitation</option>
                            </select>
                        </div>
                    </div>

                    <!-- Montant -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Montant de la Dépense (USD)</label>
                        <input wire:model="amount" type="number" placeholder="0.00" class="w-full text-sm px-4 py-2.5 rounded-xl border @error('amount') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-slate-50 dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        @error('amount') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <!-- Description -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Libellé de la Dépense</label>
                        <textarea wire:model="description" rows="3" placeholder="Ex: Paiement commission agent sur la vente PARC-001..." class="w-full text-sm px-4 py-2.5 rounded-xl border @error('description') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-slate-50 dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none resize-none"></textarea>
                        @error('description') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>

                </div>

                <div class="p-6 border-t border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/20 flex justify-end gap-3">
                    <button type="button" wire:click="closeModals" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 text-sm font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors duration-150 cursor-pointer">
                        Annuler
                    </button>
                    <button type="button" wire:click="saveTransaction" wire:loading.attr="disabled" wire:target="saveTransaction" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-rose-500 to-red-650 text-white text-sm font-bold shadow-md hover:shadow-rose-500/20 transition-all duration-150 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
                        <span wire:loading.remove wire:target="saveTransaction">💸 Valider la Dépense</span>
                        <span wire:loading wire:target="saveTransaction" class="inline-flex items-center gap-2">
                            <span class="inline-block h-4 w-4 rounded-full border-2 border-white/40 border-t-white animate-spin"></span>
                            Traitement...
                        </span>
                    </button>
                </div>

            </div>
        </div>
    @endif

    <!-- Modale d'Enregistrement de Versement (Tranche) -->
    @if($showPaymentModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl w-full max-w-md overflow-hidden shadow-2xl animate-in fade-in zoom-in-95 duration-150 flex flex-col">
                
                <div class="p-6 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-white">💰 Enregistrer un Versement client</h3>
                    <button wire:click="closeModals" class="text-slate-450 hover:text-slate-650 cursor-pointer text-xl">✕</button>
                </div>

                <div class="p-6 space-y-4">
                    
                    <!-- Montant versé -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Montant versé (USD)</label>
                        <input wire:model="pay_amount" type="number" placeholder="0.00" class="w-full text-sm px-4 py-2.5 rounded-xl border @error('pay_amount') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-slate-50 dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        @error('pay_amount') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <!-- Méthode paiement -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Compte d'encaissement</label>
                        <select wire:model="pay_method" class="w-full text-sm px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                            <option value="caisse">💵 Caisse (espèces)</option>
                            <option value="banque">🏦 Banque (bordereau / virement)</option>
                            <option value="mobile_money">📱 Mobile Money</option>
                        </select>
                    </div>

                    <!-- Référence de paiement -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Référence transaction / N° Bordereau</label>
                        <input wire:model="pay_reference" type="text" placeholder="Ex: BORD-999-CD" class="w-full text-sm px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    </div>

                    <!-- Notes -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Notes (Optionnel)</label>
                        <textarea wire:model="pay_notes" rows="2" placeholder="Saisir des précisions..." class="w-full text-sm px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 focus:outline-none focus:ring-1 focus:ring-emerald-500 resize-none"></textarea>
                    </div>

                </div>

                <div class="p-6 border-t border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/20 flex justify-end gap-3">
                    <button type="button" wire:click="closeModals" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 text-sm font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors duration-150 cursor-pointer">
                        Annuler
                    </button>
                    <button type="button" wire:click="savePayment" wire:loading.attr="disabled" wire:target="savePayment" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white text-sm font-bold shadow-md hover:shadow-emerald-500/20 transition-all duration-150 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
                        <span wire:loading.remove wire:target="savePayment">💰 Enregistrer le versement</span>
                        <span wire:loading wire:target="savePayment" class="inline-flex items-center gap-2">
                            <span class="inline-block h-4 w-4 rounded-full border-2 border-white/40 border-t-white animate-spin"></span>
                            Traitement...
                        </span>
                    </button>
                </div>

            </div>
        </div>
    @endif

</div>
