<div class="space-y-8">

    <!-- Bandeau de Bienvenue Premium -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white p-6 sm:p-8 shadow-md">
        <!-- background shape -->
        <div class="absolute right-0 bottom-0 translate-x-12 translate-y-12 w-64 h-64 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center gap-6">
            <span class="text-4xl sm:text-5xl">🏢</span>
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    {{ __('app.welcome') }}, {{ auth()->user()->name }} !
                </h2>
                <p class="text-sm text-white/80 mt-1">
                    {{ $agency->name ?? 'Votre Agence Immobilière' }} — 
                    <span class="inline-flex px-2 py-0.5 rounded bg-white/20 text-white text-xs font-bold uppercase tracking-wider ml-1">
                        {{ auth()->user()->role?->name ?? 'Assistant' }}
                    </span>
                </p>
            </div>
        </div>
    </div>

    <!-- Grille des statistiques clés (Opérationnelles & Logistiques) -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        
        <!-- Parcelles -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-xs flex items-center gap-5">
            <span class="text-3xl bg-emerald-500/10 text-emerald-500 w-12 h-12 rounded-xl flex items-center justify-center">🏞️</span>
            <div>
                <span class="block text-xs font-bold text-slate-400 uppercase">Parcelles</span>
                <span class="text-2xl font-black text-slate-800 dark:text-white">{{ $plotsCount }}</span>
                <span class="block text-[10px] text-slate-400">Total dans le parc</span>
            </div>
        </div>

        <!-- Clients -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-xs flex items-center gap-5">
            <span class="text-3xl bg-teal-500/10 text-teal-500 w-12 h-12 rounded-xl flex items-center justify-center">👥</span>
            <div>
                <span class="block text-xs font-bold text-slate-400 uppercase">Clients</span>
                <span class="text-2xl font-black text-slate-800 dark:text-white">{{ $clientsCount }}</span>
                <span class="block text-[10px] text-slate-400">Clients actifs</span>
            </div>
        </div>

        <!-- Ventes -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-xs flex items-center gap-5">
            <span class="text-3xl bg-indigo-500/10 text-indigo-500 w-12 h-12 rounded-xl flex items-center justify-center">🤝</span>
            <div>
                <span class="block text-xs font-bold text-slate-400 uppercase">Contrats Signés</span>
                <span class="text-2xl font-black text-slate-800 dark:text-white">{{ $salesCount }}</span>
                <span class="block text-[10px] text-slate-400">Ventes conclues</span>
            </div>
        </div>

        <!-- Utilisateurs -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-xs flex items-center gap-5">
            <span class="text-3xl bg-amber-500/10 text-amber-500 w-12 h-12 rounded-xl flex items-center justify-center">🛡️</span>
            <div>
                <span class="block text-xs font-bold text-slate-400 uppercase">Équipe</span>
                <span class="text-2xl font-black text-slate-800 dark:text-white">{{ $userCount }}</span>
                <span class="block text-[10px] text-slate-400">Collaborateurs</span>
            </div>
        </div>

    </div>

    <!-- Volet Financier (Réservé au Propriétaire ou Comptable) -->
    @if(auth()->user()->canManageFinances())
        <div class="space-y-4">
            <h3 class="text-lg font-bold text-slate-800 dark:text-white border-l-4 border-emerald-500 pl-2">
                💰 Analyse Financière de l'Agence
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <!-- Recettes -->
                <div class="bg-gradient-to-br from-emerald-500/10 to-teal-500/5 border border-emerald-500/20 rounded-2xl p-6 shadow-xs">
                    <span class="block text-xs font-bold text-emerald-600 dark:text-emerald-450 uppercase mb-1">Total des Recettes (Entrées)</span>
                    <span class="text-3xl font-black text-emerald-600 dark:text-emerald-400 tracking-tight">
                        {{ number_format($totalRevenue, 2) }} <span class="text-sm">USD</span>
                    </span>
                    <p class="text-[10px] text-slate-400 mt-2">Somme cumulée des acomptes et versements.</p>
                </div>

                <!-- Créances actives -->
                <div class="bg-gradient-to-br from-amber-500/10 to-orange-500/5 border border-amber-500/20 rounded-2xl p-6 shadow-xs">
                    <span class="block text-xs font-bold text-amber-600 dark:text-amber-450 uppercase mb-1">Créances en Attente (Solde dû)</span>
                    <span class="text-3xl font-black text-amber-600 dark:text-amber-400 tracking-tight">
                        {{ number_format($totalReceivables, 2) }} <span class="text-sm">USD</span>
                    </span>
                    <p class="text-[10px] text-slate-400 mt-2">Montants restants à recouvrir des clients.</p>
                </div>

                <!-- Charges / Dépenses -->
                <div class="bg-gradient-to-br from-rose-500/10 to-red-500/5 border border-rose-500/20 rounded-2xl p-6 shadow-xs">
                    <span class="block text-xs font-bold text-rose-600 dark:text-rose-450 uppercase mb-1">Total des Charges (Dépenses)</span>
                    <span class="text-3xl font-black text-rose-600 dark:text-rose-400 tracking-tight">
                        {{ number_format($totalExpenses, 2) }} <span class="text-sm">USD</span>
                    </span>
                    <p class="text-[10px] text-slate-400 mt-2">Investissements, dettes réglées et charges de fonctionnement.</p>
                </div>

            </div>
        </div>
    @endif

    <!-- Accès Rapides & Actions Opérationnelles -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 sm:p-8 shadow-xs space-y-4">
        <h3 class="font-bold text-slate-800 dark:text-white text-md">⚡ Raccourcis & Accès Rapides</h3>
        
        <div class="flex flex-wrap gap-4">
            
            <!-- Parcelles -->
            <a href="{{ route('admin.plots') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-slate-250 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800 text-sm font-bold text-slate-700 dark:text-slate-200 transition-all duration-150">
                🏞️ Gérer les Parcelles
            </a>

            <!-- Clients -->
            <a href="{{ route('admin.clients') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-slate-250 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800 text-sm font-bold text-slate-700 dark:text-slate-200 transition-all duration-150">
                👥 Gérer les Clients
            </a>

            <!-- Ventes -->
            <a href="{{ route('admin.sales') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-slate-250 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800 text-sm font-bold text-slate-700 dark:text-slate-200 transition-all duration-150">
                🤝 Gérer les Ventes
            </a>

            <!-- Finances (Si autorisé) -->
            @if(auth()->user()->canManageFinances())
                <a href="{{ route('admin.finances') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white text-sm font-bold shadow-xs hover:shadow-emerald-500/10 hover:scale-[1.01] transition-all duration-150">
                    💰 Comptabilité & Rapports
                </a>
            @endif

            <!-- Configuration Équipe -->
            @if(auth()->user()->canManageUsers())
                <a href="{{ route('users.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-slate-250 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800 text-sm font-bold text-slate-700 dark:text-slate-200 transition-all duration-150">
                    🛡️ Équipe & Assistants
                </a>
            @endif

        </div>
    </div>

</div>