<div class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-lg border border-slate-200/80 dark:border-slate-800/80 rounded-3xl p-8 shadow-lg">
    
    <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">
        📬 Laissez-nous un message
    </h3>
    <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">
        Notre équipe d'agents immobiliers est disponible 7j/7 pour répondre à toutes vos interrogations.
    </p>

    <!-- Success Alert -->
    @if (session()->has('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/25 text-emerald-600 dark:text-emerald-400 text-sm font-semibold flex items-start gap-3">
            <span>✅</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <form wire:submit.prevent="submit" class="space-y-4">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            
            <!-- Nom complet -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Nom Complet</label>
                <input wire:model="name" type="text" placeholder="Ex: Jean Mukendi" class="w-full text-sm px-4 py-2.5 rounded-xl border @error('name') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-white/50 dark:bg-slate-950/50 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
                @error('name') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <!-- Email -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Adresse Email</label>
                <input wire:model="email" type="email" placeholder="Ex: jean.mukendi@example.com" class="w-full text-sm px-4 py-2.5 rounded-xl border @error('email') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-white/50 dark:bg-slate-950/50 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
                @error('email') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            
            <!-- Téléphone -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Téléphone</label>
                <input wire:model="phone" type="text" placeholder="Ex: +243 999 999 999" class="w-full text-sm px-4 py-2.5 rounded-xl border @error('phone') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-white/50 dark:bg-slate-950/50 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
                @error('phone') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <!-- Référence Parcelle (Optionnelle) -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Référence Parcelle (Optionnel)</label>
                <input wire:model="plot_reference" type="text" placeholder="Ex: PARC-GOMA-001" class="w-full text-sm px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white/50 dark:bg-slate-950/50 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
            </div>

        </div>

        <!-- Sujet -->
        <div class="space-y-1.5">
            <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Objet du Message</label>
            <input wire:model="subject" type="text" placeholder="Ex: Renseignements pour achat de parcelle" class="w-full text-sm px-4 py-2.5 rounded-xl border @error('subject') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-white/50 dark:bg-slate-950/50 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
            @error('subject') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
        </div>

        <!-- Message -->
        <div class="space-y-1.5">
            <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Votre Message</label>
            <textarea wire:model="message" rows="5" placeholder="Décrivez votre besoin..." class="w-full text-sm px-4 py-2.5 rounded-xl border @error('message') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-white/50 dark:bg-slate-950/50 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200 resize-none"></textarea>
            @error('message') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" wire:loading.attr="disabled" wire:target="submit" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-bold shadow-md hover:shadow-emerald-500/20 hover:scale-[1.01] transition-all duration-200 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
            <span wire:loading.remove wire:target="submit">📨 Envoyer le Message</span>
            <span wire:loading wire:target="submit" class="inline-flex items-center gap-2">
                <span class="inline-block h-4 w-4 rounded-full border-2 border-white/40 border-t-white animate-spin"></span>
                Envoi en cours...
            </span>
        </button>

    </form>

</div>
