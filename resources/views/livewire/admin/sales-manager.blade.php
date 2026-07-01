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
            <h1 class="text-2xl font-extrabold text-slate-800 dark:text-white">🤝 Enregistrement des Ventes & Contrats</h1>
            <p class="text-sm text-slate-550 dark:text-slate-400">Enregistrez de nouvelles transactions foncières, générez des échéanciers et suivez les contrats.</p>
        </div>
        <button wire:click="createSale" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white text-sm font-bold shadow-md hover:shadow-emerald-500/20 hover:scale-[1.02] transition-all duration-200 cursor-pointer">
            🤝 Enregistrer une Vente
        </button>
    </div>

    <!-- Search & Filters -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 shadow-xs grid grid-cols-1 md:grid-cols-2 gap-4">
        
        <!-- Recherche par parcelle ou client -->
        <div class="relative">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Rechercher par référence parcelle ou nom client..." class="w-full text-sm px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
        </div>

        <!-- Filtrer par statut de vente -->
        <select wire:model.live="filterStatus" class="text-sm px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
            <option value="">Tous les statuts de vente</option>
            <option value="complete">Paiement Complet</option>
            <option value="partielle">Paiement Partiel</option>
            <option value="annulee">Annulée</option>
        </select>

    </div>

    <!-- Data Table -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 dark:border-slate-850 bg-slate-50 dark:bg-slate-950/50 text-xs font-bold text-slate-550 dark:text-slate-450 uppercase tracking-wider">
                        <th class="py-4 px-6">Date</th>
                        <th class="py-4 px-6">Parcelle</th>
                        <th class="py-4 px-6">Client</th>
                        <th class="py-4 px-6">Prix Vente</th>
                        <th class="py-4 px-6">Versé (Paid)</th>
                        <th class="py-4 px-6">Solde Restant</th>
                        <th class="py-4 px-6">Statut</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-850 text-sm">
                    @forelse($sales as $sale)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-950/20 transition-all duration-150">
                            <!-- Date -->
                            <td class="py-4 px-6 font-semibold">{{ $sale->sold_at->format('d/m/Y') }}</td>
                            <!-- Plot Ref -->
                            <td class="py-4 px-6 font-bold text-emerald-600">
                                {{ $sale->plot->reference }}
                                <span class="block text-[10px] text-slate-400 font-normal">à {{ $sale->plot->location }}</span>
                            </td>
                            <!-- Client -->
                            <td class="py-4 px-6 font-bold text-slate-800 dark:text-white">{{ $sale->client->name }}</td>
                            <!-- Price -->
                            <td class="py-4 px-6 font-extrabold">{{ number_format($sale->sale_price, 2) }} USD</td>
                            <!-- Amount Paid -->
                            <td class="py-4 px-6 font-extrabold text-emerald-600">{{ number_format($sale->amount_paid, 2) }} USD</td>
                            <!-- Balance -->
                            <td class="py-4 px-6 font-extrabold text-rose-500">
                                {{ number_format($sale->balance, 2) }} USD
                            </td>
                            <!-- Status -->
                            <td class="py-4 px-6">
                                @if($sale->status === 'complete')
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-600">Complet</span>
                                @elseif($sale->status === 'partielle')
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-amber-500/10 text-amber-600">Partiel</span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-rose-500/10 text-rose-600">Annulée</span>
                                @endif
                            </td>
                            <!-- Actions -->
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                @if($sale->status !== 'annulee' && auth()->user()->isProprietaire())
                                    <button wire:click="confirmCancel({{ $sale->id }})" class="px-3 py-1.5 rounded-lg bg-rose-500/10 hover:bg-rose-550 hover:text-white text-rose-600 text-xs font-bold transition-all duration-150 cursor-pointer">
                                        Annuler Contrat
                                    </button>
                                @else
                                    <span class="text-xs text-slate-400">Aucune action</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-slate-400">Aucune vente enregistrée pour le moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($sales->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-850">
                {{ $sales->links() }}
            </div>
        @endif
    </div>

    <!-- Modale de Formulaire de Vente -->
    @if($showFormModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl w-full max-w-4xl overflow-hidden shadow-2xl animate-in fade-in zoom-in-95 duration-200 flex flex-col max-h-[90vh]">
                
                <!-- Header -->
                <div class="p-6 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-white">
                        🤝 Enregistrer un Nouveau Contrat de Vente
                    </h3>
                    <button wire:click="resetForm" class="text-slate-450 hover:text-slate-650 cursor-pointer text-xl">✕</button>
                </div>

                <!-- Body (Dual Column Layout if partial is selected) -->
                <div class="p-6 overflow-y-auto flex-grow grid grid-cols-1 {{ $is_partial ? 'lg:grid-cols-2' : '' }} gap-8">
                    
                    <!-- Left Col: Core Form -->
                    <div class="space-y-4">
                        
                        <!-- Choix de la parcelle -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Sélectionner la Parcelle Disponible</label>
                            <select wire:model.live="plot_id" class="w-full text-sm px-4 py-2.5 rounded-xl border @error('plot_id') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-slate-50 dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
                                <option value="">Choisir une parcelle...</option>
                                @foreach($availablePlots as $p)
                                    <option value="{{ $p->id }}">{{ $p->reference }} - {{ $p->location }} ({{ number_format($p->surface, 0) }} m² - {{ number_format($p->price, 0) }} USD)</option>
                                @endforeach
                            </select>
                            @error('plot_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <!-- Choix du client -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Sélectionner le Client</label>
                            <select wire:model.live="client_id" class="w-full text-sm px-4 py-2.5 rounded-xl border @error('client_id') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-slate-50 dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
                                <option value="">Choisir un client...</option>
                                @foreach($clients as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone }})</option>
                                @endforeach
                            </select>
                            @error('client_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            <div class="pt-1 flex justify-end">
                                <span class="text-[10px] text-slate-400">Le client n'existe pas ? Allez dans le module <b>Clients</b> pour le créer rapidement.</span>
                            </div>
                        </div>

                        <!-- Prix Final convenu -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Prix de vente consenti (USD)</label>
                            <input wire:model.live.debounce.300ms="sale_price" type="number" placeholder="0.00" class="w-full text-sm px-4 py-2.5 rounded-xl border @error('sale_price') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-slate-50 dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
                            @error('sale_price') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <!-- Type de paiement : Complet ou Partiel -->
                        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-950/40 border border-slate-200/50 dark:border-slate-800/50 space-y-3">
                            <label class="flex items-center gap-2.5 text-sm font-bold text-slate-700 dark:text-slate-300 cursor-pointer">
                                <input type="checkbox" wire:model.live="is_partial" class="rounded text-emerald-500 focus:ring-emerald-500 w-4 h-4">
                                💳 Paiement échelonné (Par tranches / crédit)
                            </label>
                            <p class="text-xs text-slate-400">Cochez cette case si le client paye un acompte initial et règle le solde restant par mensualités.</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <!-- Acompte initial versé -->
                            <div class="space-y-1.5">
                                <label class="text-xs font-bold text-slate-500 dark:text-slate-400">
                                    {{ $is_partial ? 'Acompte initial versé (USD)' : 'Montant payé (USD)' }}
                                </label>
                                <input wire:model.live.debounce.300ms="amount_paid" type="number" placeholder="0.00" class="w-full text-sm px-4 py-2.5 rounded-xl border @error('amount_paid') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-slate-50 dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
                                @error('amount_paid') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>

                            <!-- Méthode de paiement -->
                            <div class="space-y-1.5">
                                <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Méthode de paiement</label>
                                <select wire:model="payment_method" class="w-full text-sm px-4 py-2.5 rounded-xl border @error('payment_method') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-slate-50 dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
                                    <option value="caisse">💵 Caisse (Espèces)</option>
                                    <option value="banque">🏦 Banque (Virement/Bordereau)</option>
                                    <option value="mobile_money">📱 Mobile Money</option>
                                </select>
                                @error('payment_method') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Numéro de référence de transaction -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Référence/N° Bordereau (Si Banque/Mobile Money)</label>
                            <input wire:model="reference_number" type="text" placeholder="Ex: TXN-999-BORD" class="w-full text-sm px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
                        </div>

                    </div>

                    <!-- Right Col: Dynamically Generated Instalments (Visible only if is_partial is checked) -->
                    @if($is_partial)
                        <div class="bg-slate-50 dark:bg-slate-950/20 border border-slate-200/50 dark:border-slate-800/50 rounded-3xl p-6 space-y-6 flex flex-col justify-between">
                            
                            <div class="space-y-4">
                                <div class="border-b border-slate-200 dark:border-slate-800 pb-3">
                                    <h4 class="font-bold text-slate-850 dark:text-white text-md flex items-center gap-2">
                                        🗓️ Configuration de l'Échéancier
                                    </h4>
                                    <p class="text-xs text-slate-400">Planifiez les échéances et tranches de paiement du solde.</p>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <!-- Nombre d'échéances -->
                                    <div class="space-y-1.5">
                                        <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Nombre d'échéances</label>
                                        <input wire:model.live="instalments_count" type="number" min="1" max="12" class="w-full text-sm px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
                                    </div>

                                    <!-- Fréquence -->
                                    <div class="space-y-1.5">
                                        <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Fréquence de paiement</label>
                                        <select wire:model.live="instalments_frequency" class="w-full text-sm px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
                                            <option value="mensuel">Mensuelle (tous les mois)</option>
                                            <option value="bimensuel">Bimensuelle (tous les 15 jours)</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Solde restant à payer récap -->
                                <div class="p-4 rounded-2xl bg-rose-500/5 border border-rose-500/10 flex items-center justify-between text-sm">
                                    <span class="font-bold text-rose-550">Solde restant à planifier :</span>
                                    <span class="font-black text-rose-550 text-md">
                                        {{ number_format(max(0.00, (float)$sale_price - (float)$amount_paid), 2) }} USD
                                    </span>
                                </div>

                                <!-- Dynamic Preview Rows -->
                                @if(!empty($custom_instalments))
                                    <div class="space-y-2 max-h-56 overflow-y-auto pr-1">
                                        <label class="text-xs font-bold text-slate-400 block">Aperçu en temps réel des tranches :</label>
                                        @foreach($custom_instalments as $index => $inst)
                                            <div class="p-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl flex items-center justify-between text-xs gap-3">
                                                <span class="font-bold text-slate-400">Tranche {{ $index + 1 }}</span>
                                                <span class="font-semibold">📅 Échéance : {{ \Carbon\Carbon::parse($inst['due_date'])->format('d/m/Y') }}</span>
                                                <span class="font-black text-emerald-600">{{ number_format($inst['due_amount'], 2) }} USD</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <p class="text-[10px] text-slate-400 leading-relaxed">Le fait d'enregistrer le contrat créera automatiquement ces échéances. Le client pourra ensuite verser ses tranches en caisse ou en banque sur la base de cet échéancier.</p>
                        </div>
                    @endif

                </div>

                <!-- Footer -->
                <div class="p-6 border-t border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/20 flex justify-end gap-3">
                    <button type="button" wire:click="resetForm" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 text-sm font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors duration-150 cursor-pointer">
                        Annuler
                    </button>
                    <button type="button" wire:click="saveSale" wire:loading.attr="disabled" wire:target="saveSale" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white text-sm font-bold shadow-md hover:shadow-emerald-500/20 transition-all duration-150 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
                        <span wire:loading.remove wire:target="saveSale">✍️ Signer & Enregistrer le Contrat</span>
                        <span wire:loading wire:target="saveSale" class="inline-flex items-center gap-2">
                            <span class="inline-block h-4 w-4 rounded-full border-2 border-white/40 border-t-white animate-spin"></span>
                            Traitement...
                        </span>
                    </button>
                </div>

            </div>
        </div>
    @endif

    <!-- Modale d'Annulation de Contrat -->
    @if($showCancelModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl w-full max-w-md overflow-hidden shadow-2xl p-6 space-y-6 animate-in fade-in zoom-in-95 duration-150">
                <div class="text-center space-y-3">
                    <span class="text-4xl block">🚨</span>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">Annuler le contrat de vente</h3>
                    <p class="text-sm text-slate-550 dark:text-slate-400">
                        Êtes-vous sûr de vouloir annuler ce contrat de vente ? Cette action remettra instantanément la parcelle correspondante au statut <b>Disponible</b>. L'historique de cette vente restera enregistré à des fins de comptabilité (statut "Annulée").
                    </p>
                </div>
                <div class="flex justify-center gap-3">
                    <button type="button" wire:click="$set('showCancelModal', false)" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 text-sm font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors duration-150 cursor-pointer">
                        Conserver Contrat
                    </button>
                    <button type="button" wire:click="cancelSale" wire:loading.attr="disabled" wire:target="cancelSale" style="background-color: #dc2626; color: #ffffff;" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold transition-all duration-150 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed hover:opacity-90">
                        <span wire:loading.remove wire:target="cancelSale">Annuler Définitivement</span>
                        <span wire:loading wire:target="cancelSale" class="inline-flex items-center gap-2">
                            <span class="inline-block h-4 w-4 rounded-full border-2 border-white/40 border-t-white animate-spin"></span>
                            Traitement...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>
