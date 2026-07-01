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
            <h1 class="text-2xl font-extrabold text-slate-800 dark:text-white">👥 Gestion de la Clientèle</h1>
            <p class="text-sm text-slate-550 dark:text-slate-400">Enregistrez les clients, consultez l'historique de leurs acquisitions et de leurs paiements.</p>
        </div>
        <button wire:click="createClient" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white text-sm font-bold shadow-md hover:shadow-emerald-500/20 hover:scale-[1.02] transition-all duration-200 cursor-pointer">
            👥 Enregistrer un Client
        </button>
    </div>

    <!-- Search & Filters -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 shadow-xs">
        <div class="relative">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Rechercher par nom, téléphone, email..." class="w-full text-sm px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 dark:border-slate-850 bg-slate-50 dark:bg-slate-950/50 text-xs font-bold text-slate-550 dark:text-slate-450 uppercase tracking-wider">
                        <th class="py-4 px-6">Client</th>
                        <th class="py-4 px-6">Téléphone</th>
                        <th class="py-4 px-6">Email</th>
                        <th class="py-4 px-6">Adresse</th>
                        <th class="py-4 px-6 text-center">Acquisitions</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-850 text-sm">
                    @forelse($clients as $client)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-950/20 transition-all duration-150">
                            <!-- Name -->
                            <td class="py-4 px-6 font-bold text-slate-800 dark:text-white">{{ $client->name }}</td>
                            <!-- Phone -->
                            <td class="py-4 px-6 font-semibold">{{ $client->phone }}</td>
                            <!-- Email -->
                            <td class="py-4 px-6 text-slate-500 dark:text-slate-400">{{ $client->email ?: 'N/A' }}</td>
                            <!-- Address -->
                            <td class="py-4 px-6 text-slate-500 dark:text-slate-400">{{ $client->address ?: 'N/A' }}</td>
                            <!-- Acquisitions count -->
                            <td class="py-4 px-6 text-center">
                                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-350">
                                    {{ $client->sales()->where('status', '!=', 'annulee')->count() }} lot(s)
                                </span>
                            </td>
                            <!-- Actions -->
                            <td class="py-4 px-6 text-right space-x-1.5 whitespace-nowrap">
                                <button wire:click="viewDetail({{ $client->id }})" class="px-3 py-1.5 rounded-lg bg-emerald-500/10 hover:bg-emerald-550 hover:text-white text-emerald-600 text-xs font-bold transition-all duration-155 cursor-pointer">
                                    Fiche Profil
                                </button>
                                <button wire:click="editClient({{ $client->id }})" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-bold transition-all duration-150 cursor-pointer">
                                    Edit
                                </button>
                                @if(auth()->user()->isProprietaire())
                                    <button wire:click="confirmDelete({{ $client->id }})" class="px-3 py-1.5 rounded-lg bg-rose-500/10 hover:bg-rose-550 hover:text-white text-rose-600 text-xs font-bold transition-all duration-150 cursor-pointer">
                                        Delete
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400">Aucun client enregistré pour le moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($clients->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-850">
                {{ $clients->links() }}
            </div>
        @endif
    </div>

    <!-- Modale de Fiche Profil Détaillée -->
    @if($showDetailModal && $selectedClient)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl w-full max-w-4xl overflow-hidden shadow-2xl animate-in fade-in zoom-in-95 duration-200 flex flex-col max-h-[90vh]">
                
                <!-- Header -->
                <div class="p-6 border-b border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/30 flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-slate-800 dark:text-white">👤 Fiche Client : {{ $selectedClient->name }}</h3>
                        <p class="text-xs text-slate-400">Enregistré le {{ $selectedClient->created_at->format('d/m/Y') }}</p>
                    </div>
                    <button wire:click="closeModals" class="text-slate-450 hover:text-slate-650 cursor-pointer text-xl">✕</button>
                </div>

                <!-- Body (Scrollable) -->
                <div class="p-6 overflow-y-auto space-y-6 flex-grow">
                    
                    <!-- Client Basic Details Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 border-b border-slate-100 dark:border-slate-800 pb-4 text-sm">
                        <div>
                            <span class="block text-xs text-slate-400 font-semibold mb-0.5">📞 Téléphone</span>
                            <span class="font-bold text-slate-850 dark:text-white">{{ $selectedClient->phone }}</span>
                        </div>
                        <div>
                            <span class="block text-xs text-slate-400 font-semibold mb-0.5">✉️ Email</span>
                            <span class="font-bold text-slate-850 dark:text-white">{{ $selectedClient->email ?: 'Non renseigné' }}</span>
                        </div>
                        <div>
                            <span class="block text-xs text-slate-400 font-semibold mb-0.5">📍 Adresse</span>
                            <span class="font-bold text-slate-850 dark:text-white">{{ $selectedClient->address ?: 'Non renseignée' }}</span>
                        </div>
                    </div>

                    <!-- Acquisitions Historique -->
                    <div class="space-y-3">
                        <h4 class="font-bold text-slate-800 dark:text-white text-md border-l-4 border-emerald-500 pl-2">
                            🗺️ Historique des Acquisitions Foncieres
                        </h4>
                        
                        @php $activeSales = $selectedClient->sales->where('status', '!=', 'annulee'); @endphp
                        @if($activeSales->isEmpty())
                            <p class="text-sm text-slate-400">Ce client n'a encore acheté aucune parcelle.</p>
                        @else
                            <div class="border border-slate-200 dark:border-slate-800 rounded-2xl overflow-hidden divide-y divide-slate-100 dark:divide-slate-850">
                                @foreach($activeSales as $sale)
                                    <div class="p-4 bg-slate-50/50 dark:bg-slate-950/20 grid grid-cols-1 md:grid-cols-4 gap-4 items-center text-sm">
                                        <div>
                                            <span class="text-xs font-bold text-emerald-500 uppercase tracking-wider">{{ $sale->plot->reference }}</span>
                                            <p class="font-bold text-slate-800 dark:text-white">Parcelle à {{ $sale->plot->location }}</p>
                                            <span class="text-xs text-slate-400">Superficie : {{ number_format($sale->plot->surface, 0) }} m²</span>
                                        </div>
                                        <div>
                                            <span class="block text-xs text-slate-400">Prix de vente</span>
                                            <span class="font-bold">{{ number_format($sale->sale_price, 2) }} USD</span>
                                        </div>
                                        <div>
                                            <span class="block text-xs text-slate-400">Montant versé</span>
                                            <span class="font-bold text-emerald-600">{{ number_format($sale->amount_paid, 2) }} USD</span>
                                        </div>
                                        <div>
                                            <span class="block text-xs text-slate-400">Solde restant</span>
                                            <span class="font-black text-rose-500">{{ number_format($sale->balance, 2) }} USD</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Payments Log -->
                    <div class="space-y-3">
                        <h4 class="font-bold text-slate-800 dark:text-white text-md border-l-4 border-emerald-500 pl-2">
                            💰 Journal des Paiements Effectués
                        </h4>
                        
                        @php $payments = $selectedClient->payments->sortByDesc('payment_date'); @endphp
                        @if($payments->isEmpty())
                            <p class="text-sm text-slate-400">Aucun paiement enregistré pour ce client.</p>
                        @else
                            <div class="border border-slate-200 dark:border-slate-800 rounded-2xl overflow-hidden">
                                <table class="w-full text-left text-sm">
                                    <tr class="bg-slate-50 dark:bg-slate-950 text-xs font-bold text-slate-400 uppercase border-b border-slate-200 dark:border-slate-800">
                                        <th class="p-3">Date</th>
                                        <th class="p-3">Parcelle</th>
                                        <th class="p-3">Méthode</th>
                                        <th class="p-3">Réf/Bordereau</th>
                                        <th class="p-3 text-right">Montant</th>
                                    </tr>
                                    @foreach($payments as $pay)
                                        <tr class="border-b border-slate-100 dark:border-slate-850 hover:bg-slate-50 dark:hover:bg-slate-950/20">
                                            <td class="p-3 font-semibold">{{ $pay->payment_date->format('d/m/Y H:i') }}</td>
                                            <td class="p-3 font-bold text-slate-500">{{ $pay->sale->plot->reference }}</td>
                                            <td class="p-3 text-xs capitalize"><span class="px-2 py-0.5 rounded-lg bg-slate-100 dark:bg-slate-800">{{ $pay->payment_method }}</span></td>
                                            <td class="p-3 text-xs font-mono">{{ $pay->reference_number ?: 'N/A' }}</td>
                                            <td class="p-3 font-extrabold text-emerald-600 text-right">{{ number_format($pay->amount, 2) }} USD</td>
                                        </tr>
                                    @endforeach
                                </table>
                            </div>
                        @endif
                    </div>

                </div>

                <!-- Footer -->
                <div class="p-6 border-t border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/30 flex justify-end">
                    <button type="button" wire:click="closeModals" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-sm font-bold transition-all duration-150 cursor-pointer">
                        Fermer le profil
                    </button>
                </div>

            </div>
        </div>
    @endif

    <!-- Modale de Formulaire d'Ajout / Édition (Formulaire) -->
    @if($showFormModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl w-full max-w-lg overflow-hidden shadow-2xl animate-in fade-in zoom-in-95 duration-205 flex flex-col">
                
                <!-- Header -->
                <div class="p-6 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-white">
                        {{ $editingClient ? '📝 Modifier les informations client' : '👤 Enregistrer un Nouveau Client' }}
                    </h3>
                    <button wire:click="closeModals" class="text-slate-450 hover:text-slate-650 cursor-pointer text-xl">✕</button>
                </div>

                <!-- Body -->
                <div class="p-6 space-y-4">
                    
                    <!-- Nom complet -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Nom Complet</label>
                        <input wire:model="name" type="text" placeholder="Ex: Jean Mukendi" class="w-full text-sm px-4 py-2.5 rounded-xl border @error('name') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-slate-50 dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
                        @error('name') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <!-- Téléphone -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Téléphone</label>
                        <input wire:model="phone" type="text" placeholder="Ex: +243 999 999 999" class="w-full text-sm px-4 py-2.5 rounded-xl border @error('phone') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-slate-50 dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
                        @error('phone') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <!-- Email -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Adresse Email</label>
                        <input wire:model="email" type="email" placeholder="Ex: jean.mukendi@example.com" class="w-full text-sm px-4 py-2.5 rounded-xl border @error('email') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-slate-50 dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
                        @error('email') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <!-- Adresse physique -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Adresse Physique</label>
                        <input wire:model="address" type="text" placeholder="Ex: Av. du Lac, Q. Himbi" class="w-full text-sm px-4 py-2.5 rounded-xl border @error('address') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-slate-50 dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
                        @error('address') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>

                </div>

                <!-- Footer -->
                <div class="p-6 border-t border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/20 flex justify-end gap-3">
                    <button type="button" wire:click="closeModals" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 text-sm font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors duration-150 cursor-pointer">
                        Annuler
                    </button>
                    <button type="button" wire:click="saveClient" wire:loading.attr="disabled" wire:target="saveClient" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white text-sm font-bold shadow-md hover:shadow-emerald-500/20 transition-all duration-150 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
                        <span wire:loading.remove wire:target="saveClient">{{ $editingClient ? 'Modifier le client' : 'Enregistrer' }}</span>
                        <span wire:loading wire:target="saveClient" class="inline-flex items-center gap-2">
                            <span class="inline-block h-4 w-4 rounded-full border-2 border-white/40 border-t-white animate-spin"></span>
                            Traitement...
                        </span>
                    </button>
                </div>

            </div>
        </div>
    @endif

    <!-- Modale de Confirmation de Suppression -->
    @if($showDeleteModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl w-full max-w-md overflow-hidden shadow-2xl p-6 space-y-6 animate-in fade-in zoom-in-95 duration-150">
                <div class="text-center space-y-3">
                    <span class="text-4xl block">⚠️</span>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">Confirmer la suppression</h3>
                    <p class="text-sm text-slate-550 dark:text-slate-400">
                        Êtes-vous sûr de vouloir supprimer définitivement ce profil client ? Cette action est irréversible et supprimera toutes les informations le concernant.
                    </p>
                </div>
                <div class="flex justify-center gap-3">
                    <button type="button" wire:click="closeModals" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 text-sm font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors duration-150 cursor-pointer">
                        Annuler
                    </button>
                    <button type="button" wire:click="deleteClient" wire:loading.attr="disabled" wire:target="deleteClient" style="background-color: #dc2626; color: #ffffff;" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold transition-all duration-150 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed hover:opacity-90">
                        <span wire:loading.remove wire:target="deleteClient">Supprimer définitivement</span>
                        <span wire:loading wire:target="deleteClient" class="inline-flex items-center gap-2">
                            <span class="inline-block h-4 w-4 rounded-full border-2 border-white/40 border-t-white animate-spin"></span>
                            Suppression...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>
