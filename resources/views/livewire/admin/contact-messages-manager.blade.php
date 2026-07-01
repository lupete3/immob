<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800 dark:text-white">Messages des visiteurs</h1>
            <p class="text-sm text-slate-550 dark:text-slate-400">Demandes envoyées depuis la page d'accueil et les fiches parcelles.</p>
        </div>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">
            {{ number_format($unreadCount) }} non lu(s)
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4">
        <div class="grid grid-cols-1 md:grid-cols-[1fr_220px] gap-3">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Rechercher nom, téléphone, email, sujet, parcelle..." class="text-sm px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            <select wire:model.live="status" class="text-sm px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                <option value="unread">Non lus</option>
                <option value="all">Tous</option>
                <option value="read">Lus</option>
            </select>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-950/40 border-b border-slate-200 dark:border-slate-800 text-xs uppercase text-slate-400">
                        <th class="p-4">Visiteur</th>
                        <th class="p-4">Sujet</th>
                        <th class="p-4">Parcelle</th>
                        <th class="p-4">Date</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-850">
                    @forelse($messages as $message)
                        <tr class="{{ $message->read_at ? '' : 'bg-emerald-50/50 dark:bg-emerald-950/10' }}">
                            <td class="p-4 min-w-[220px]">
                                <div class="font-bold text-slate-800 dark:text-white">{{ $message->name }}</div>
                                <div class="text-xs text-slate-400">{{ $message->phone }} - {{ $message->email }}</div>
                            </td>
                            <td class="p-4 min-w-[260px]">
                                <div class="font-bold text-slate-700 dark:text-slate-200">{{ $message->subject }}</div>
                                <div class="text-xs text-slate-400 line-clamp-1">{{ $message->message }}</div>
                            </td>
                            <td class="p-4">
                                @if($message->plot_reference)
                                    <span class="inline-flex rounded-lg bg-slate-100 dark:bg-slate-800 px-2 py-1 text-xs font-bold text-slate-600 dark:text-slate-300">{{ $message->plot_reference }}</span>
                                @else
                                    <span class="text-xs text-slate-400">Demande générale</span>
                                @endif
                            </td>
                            <td class="p-4 text-xs font-semibold text-slate-500">{{ $message->created_at->format('d/m/Y H:i') }}</td>
                            <td class="p-4 text-right whitespace-nowrap">
                                <button wire:click="viewMessage({{ $message->id }})" class="px-3 py-1.5 rounded-lg text-xs font-bold text-white hover:opacity-90" style="background-color:#0f766e;">
                                    Voir
                                </button>
                                @if($message->read_at)
                                    <button wire:click="markUnread({{ $message->id }})" class="ml-1 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-600">
                                        Non lu
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-slate-400">Aucun message trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($messages->hasPages())
            <div class="p-4 border-t border-slate-100 dark:border-slate-850">
                {{ $messages->links() }}
            </div>
        @endif
    </div>

    @if($showDetailModal && $selectedMessage)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl w-full max-w-2xl overflow-hidden shadow-2xl">
                <div class="p-6 border-b border-slate-100 dark:border-slate-800 flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800 dark:text-white">{{ $selectedMessage->subject }}</h3>
                        <p class="text-xs text-slate-400">Reçu le {{ $selectedMessage->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <button wire:click="closeModals" class="text-xl text-slate-400 hover:text-slate-600">×</button>
                </div>

                <div class="p-6 space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="block text-xs font-bold uppercase text-slate-400">Nom</span>
                            <span class="font-bold">{{ $selectedMessage->name }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-bold uppercase text-slate-400">Téléphone</span>
                            <span class="font-bold">{{ $selectedMessage->phone }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-bold uppercase text-slate-400">Email</span>
                            <span class="font-bold">{{ $selectedMessage->email }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-bold uppercase text-slate-400">Parcelle</span>
                            <span class="font-bold">{{ $selectedMessage->plot_reference ?: 'Demande générale' }}</span>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-slate-50 dark:bg-slate-950/40 border border-slate-200 dark:border-slate-800 p-4">
                        <span class="block text-xs font-bold uppercase text-slate-400 mb-2">Message</span>
                        <p class="text-sm leading-7 text-slate-700 dark:text-slate-200 whitespace-pre-line">{{ $selectedMessage->message }}</p>
                    </div>
                </div>

                <div class="p-6 border-t border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/20 flex justify-end">
                    <button wire:click="closeModals" class="px-5 py-2.5 rounded-xl bg-slate-800 text-white text-sm font-bold hover:bg-slate-700">
                        Fermer
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
