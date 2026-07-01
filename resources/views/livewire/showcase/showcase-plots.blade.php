<div class="space-y-8">
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
        <div class="grid gap-4 md:grid-cols-4">
            <div>
                <label class="mb-2 block text-xs font-black uppercase tracking-[0.16em] text-slate-500">Localisation</label>
                <input wire:model.live.debounce.300ms="searchLocation" type="text" placeholder="Goma, Himbi, Kyeshero..." class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-800 outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10">
            </div>

            <div>
                <label class="mb-2 block text-xs font-black uppercase tracking-[0.16em] text-slate-500">Prix maximum</label>
                <input wire:model.live.debounce.300ms="maxPrice" type="number" placeholder="25000" class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-800 outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10">
            </div>

            <div>
                <label class="mb-2 block text-xs font-black uppercase tracking-[0.16em] text-slate-500">Surface min.</label>
                <input wire:model.live.debounce.300ms="minSurface" type="number" placeholder="200" class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-800 outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10">
            </div>

            <div>
                <label class="mb-2 block text-xs font-black uppercase tracking-[0.16em] text-slate-500">Surface max.</label>
                <div class="flex gap-2">
                    <input wire:model.live.debounce.300ms="maxSurface" type="number" placeholder="1000" class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-800 outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10">
                    <button wire:click="resetFilters" type="button" class="rounded-lg border border-slate-200 px-4 text-sm font-black text-slate-600 transition hover:border-slate-300 hover:bg-slate-50">
                        Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div wire:loading class="rounded-lg border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-bold text-teal-800">
        Chargement des parcelles...
    </div>

    @if($plots->isEmpty())
        <div class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center">
            <h3 class="text-lg font-extrabold text-slate-950">Aucune parcelle trouvee</h3>
            <p class="mt-2 text-sm text-slate-600">Modifiez vos filtres pour elargir la recherche.</p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
            @foreach($plots as $plot)
                @php
                    $firstImage = $plot->images[0] ?? null;
                    $firstImageUrl = $firstImage
                        ? (str_starts_with($firstImage, 'http') ? $firstImage : url('media/' . ltrim($firstImage, '/')))
                        : null;
                @endphp

                <article class="group flex h-full flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                    <div class="relative h-56 overflow-hidden bg-slate-200">
                        @if($firstImageUrl)
                            <img src="{{ $firstImageUrl }}" alt="Parcelle {{ $plot->reference }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        @else
                            <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=80" alt="Terrain constructible" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        @endif

                        <div class="absolute left-4 top-4 rounded-full bg-white/92 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-teal-700 shadow-sm">
                            {{ $plot->status }}
                        </div>
                        <div class="absolute bottom-4 right-4 rounded-lg bg-slate-950/88 px-3 py-2 text-sm font-black text-white">
                            {{ number_format($plot->surface, 0) }} m2
                        </div>
                    </div>

                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex items-center justify-between gap-4">
                            <p class="text-xs font-black uppercase tracking-[0.2em] text-teal-700">{{ $plot->reference }}</p>
                            <p class="text-xs font-bold text-slate-400">Disponible</p>
                        </div>

                        <h3 class="mt-3 text-xl font-extrabold text-slate-950">Parcelle a {{ $plot->location }}</h3>
                        <p class="mt-3 line-clamp-3 text-sm leading-6 text-slate-600">
                            {{ $plot->description ?: 'Parcelle constructible avec dossier disponible pour verification et visite physique.' }}
                        </p>

                        <div class="mt-5 grid grid-cols-2 gap-3 text-sm">
                            <div class="rounded-lg bg-slate-50 p-3">
                                <p class="text-xs font-bold text-slate-500">Surface</p>
                                <p class="font-black text-slate-950">{{ number_format($plot->surface, 0) }} m2</p>
                            </div>
                            <div class="rounded-lg bg-slate-50 p-3">
                                <p class="text-xs font-bold text-slate-500">Prix</p>
                                <p class="font-black text-slate-950">{{ number_format($plot->price, 0) }} USD</p>
                            </div>
                        </div>

                        <div class="mt-auto flex items-center justify-between gap-4 border-t border-slate-100 pt-5">
                            <span class="text-lg font-extrabold text-slate-950">{{ number_format($plot->price, 0) }} <span class="text-sm text-teal-700">USD</span></span>
                            <a href="{{ route('showcase.plot.show', $plot->reference) }}" class="inline-flex items-center justify-center rounded-lg bg-slate-950 px-4 py-2.5 text-sm font-black text-white transition hover:bg-teal-700">
                                Voir details
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $plots->links() }}
        </div>
    @endif
</div>
