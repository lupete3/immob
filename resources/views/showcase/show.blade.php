@extends('layouts.public')

@section('title', 'Parcelle ' . $plot->reference)

@section('content')
    @php
        $fallbackPlotImage = 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1400&q=85';
        $images = $plot->images ?? [];
        $mainImage = $images[0] ?? null;
        $mainImageUrl = $mainImage ? (str_starts_with($mainImage, 'http') ? $mainImage : url('media/' . ltrim($mainImage, '/'))) : $fallbackPlotImage;
    @endphp

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">

    <section class="bg-slate-50 py-10 sm:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="mb-8 flex flex-wrap items-center gap-2 text-sm font-semibold text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-teal-700">Accueil</a>
                <span>/</span>
                <a href="{{ route('home') }}#parcelles" class="hover:text-teal-700">Parcelles</a>
                <span>/</span>
                <span class="text-slate-950">{{ $plot->reference }}</span>
            </nav>

            <div class="grid gap-10 lg:grid-cols-[1.4fr_0.8fr]">
                <div class="space-y-8">
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="relative h-[28rem] bg-slate-200">
                            <img
                                src="{{ $mainImageUrl }}"
                                onerror="this.onerror=null;this.src='{{ $fallbackPlotImage }}';"
                                alt="Parcelle {{ $plot->reference }}"
                                class="h-full w-full object-cover"
                            >
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/90 via-slate-950/45 to-transparent p-6 sm:p-8">
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="rounded-full bg-white px-3 py-1 text-xs font-black uppercase tracking-[0.18em] text-teal-700">{{ $plot->status }}</span>
                                    <span class="rounded-full bg-slate-950/70 px-3 py-1 text-xs font-bold text-white">{{ $plot->reference }}</span>
                                </div>
                                <h1 class="mt-4 max-w-3xl text-3xl font-extrabold tracking-tight text-white sm:text-5xl">
                                    Parcelle a {{ $plot->location }}
                                </h1>
                                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-200 sm:text-base">
                                    {{ number_format($plot->surface, 0) }} m2 disponibles pour un projet residentiel ou d'investissement.
                                </p>
                            </div>
                        </div>

                        @if(count($images) > 1)
                            <div class="grid gap-3 p-4 sm:grid-cols-3">
                                @foreach(array_slice($images, 1, 3) as $index => $img)
                                    @php
                                        $imageUrl = str_starts_with($img, 'http') ? $img : url('media/' . ltrim($img, '/'));
                                    @endphp
                                    <img
                                        src="{{ $imageUrl }}"
                                        onerror="this.onerror=null;this.src='{{ $fallbackPlotImage }}';"
                                        alt="Parcelle {{ $plot->reference }} photo {{ $index + 2 }}"
                                        class="h-36 w-full rounded-xl object-cover"
                                    >
                                @endforeach
                            </div>
                        @elseif(empty($images))
                            <div class="border-t border-slate-100 bg-slate-50 px-5 py-4 text-sm text-slate-600">
                                Photo indicative: aucune photo terrain n'est encore enregistree pour cette parcelle.
                            </div>
                        @endif
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                        <h2 class="text-2xl font-extrabold text-slate-950">Description</h2>
                        <p class="mt-4 leading-8 text-slate-600">
                            {{ $plot->description ?: 'Cette parcelle presente une localisation interessante et un potentiel adapte aux projets residentiels ou commerciaux. Contactez notre equipe pour verifier le dossier, organiser une visite et recevoir les documents disponibles.' }}
                        </p>

                        <div class="mt-6 grid gap-4 sm:grid-cols-4">
                            <div class="rounded-xl bg-slate-50 p-4">
                                <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Surface</p>
                                <p class="mt-2 text-lg font-black text-slate-950">{{ number_format($plot->surface, 0) }} m2</p>
                            </div>
                            <div class="rounded-xl bg-slate-50 p-4">
                                <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Localisation</p>
                                <p class="mt-2 text-lg font-black text-slate-950">{{ $plot->location }}</p>
                            </div>
                            <div class="rounded-xl bg-slate-50 p-4">
                                <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Statut</p>
                                <p class="mt-2 text-lg font-black text-teal-700">{{ ucfirst($plot->status) }}</p>
                            </div>
                            <div class="rounded-xl bg-slate-50 p-4">
                                <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Reference</p>
                                <p class="mt-2 text-lg font-black text-slate-950">{{ $plot->reference }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                        <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <h2 class="text-2xl font-extrabold text-slate-950">Localisation</h2>
                                <p class="mt-2 text-sm text-slate-500">Position GPS indicative de la parcelle.</p>
                            </div>
                            <p class="text-xs font-bold text-slate-500">
                                Lat: {{ number_format($plot->latitude ?? -1.6705, 4) }},
                                Lng: {{ number_format($plot->longitude ?? 29.2285, 4) }}
                            </p>
                        </div>
                        <div id="map" class="h-96 overflow-hidden rounded-xl border border-slate-200"></div>
                    </div>
                </div>

                <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <p class="text-xs font-black uppercase tracking-[0.2em] text-slate-500">Prix de vente</p>
                        <p class="mt-3 text-4xl font-black tracking-tight text-slate-950">
                            {{ number_format($plot->price, 0) }} <span class="text-base text-teal-700">USD</span>
                        </p>

                        <div class="mt-6 space-y-3 text-sm font-semibold text-slate-600">
                            <p class="rounded-lg bg-slate-50 p-3">Dossier disponible sur demande</p>
                            <p class="rounded-lg bg-slate-50 p-3">Visite terrain possible avec l'agence</p>
                            <p class="rounded-lg bg-slate-50 p-3">Paiement documente et suivi</p>
                        </div>

                        <a href="#contact-widget" class="mt-6 inline-flex w-full items-center justify-center rounded-lg bg-teal-600 px-5 py-3.5 text-sm font-black text-white hover:bg-teal-700">
                            Demander une visite
                        </a>
                    </div>

                    <div id="contact-widget">
                        @livewire('showcase.contact-form', ['plotReference' => $plot->reference])
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var lat = {{ $plot->latitude ?? -1.6705 }};
            var lng = {{ $plot->longitude ?? 29.2285 }};

            var map = L.map('map').setView([lat, lng], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            var marker = L.marker([lat, lng]).addTo(map);
            marker.bindPopup('<b>Parcelle {{ $plot->reference }}</b><br>{{ number_format($plot->surface, 0) }} m2<br>{{ number_format($plot->price, 0) }} USD').openPopup();
        });
    </script>
@endsection
