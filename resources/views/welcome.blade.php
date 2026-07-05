@extends('layouts.public')

@section('title', $homepageSettings['header_title'] ?? 'Achat de parcelles securise')

@section('content')
    @php
        $getHomepageImageUrl = function($path, $default) {
            if (empty($path)) return asset($default);
            if (str_starts_with($path, 'http')) return $path;
            if (str_contains($path, 'homepage/')) {
                $cleanPath = ltrim(str_replace('storage/', '', $path), '/');
                return url('media/' . $cleanPath);
            }
            return asset($path);
        };
    @endphp

    <section id="accueil" class="relative overflow-hidden text-white theme-secondary-bg">
        <div class="absolute inset-0">
            <img
                src="{{ $getHomepageImageUrl($homepageSettings['hero_image'] ?? null, 'images/hero-background.jpg') }}"
                alt="Terrain constructible au coucher du soleil"
                class="h-full w-full object-cover opacity-55"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/86 to-slate-950/25"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-24">
            <div class="grid gap-12 lg:grid-cols-[1.05fr_0.95fr] lg:items-end">
                <div class="max-w-3xl">
                    <p class="inline-flex rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.22em] theme-primary-text backdrop-blur">
                        {{ $homepageSettings['hero_badge'] ?? 'Parcelles verifiees a Goma' }}
                    </p>

                    <h1 class="mt-8 text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl">
                        {{ $homepageSettings['hero_title'] ?? 'Achetez une parcelle avec un dossier clair, pas avec des promesses.' }}
                    </h1>

                    <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-200">
                        {{ $homepageSettings['hero_description'] ?? 'Consultez des terrains disponibles, comparez les surfaces et lancez une visite avec une agence qui documente les titres, les paiements et chaque etape de la vente.' }}
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ $homepageSettings['hero_btn_primary_url'] ?? '#parcelles' }}" class="inline-flex items-center justify-center rounded-lg px-6 py-3.5 text-sm font-extrabold text-white shadow-lg hover:opacity-90 theme-primary-bg">
                            {{ $homepageSettings['hero_btn_primary_text'] ?? 'Voir les parcelles' }}
                        </a>
                        <a href="{{ $homepageSettings['hero_btn_secondary_url'] ?? '#contact' }}" class="inline-flex items-center justify-center rounded-lg border border-white/25 bg-white/10 px-6 py-3.5 text-sm font-extrabold text-white backdrop-blur hover:bg-white/15">
                            {{ $homepageSettings['hero_btn_secondary_text'] ?? 'Planifier une visite' }}
                        </a>
                    </div>

                    <div class="mt-10 grid max-w-2xl grid-cols-3 gap-4 border-t border-white/15 pt-8">
                        <div>
                            <p class="text-3xl font-black">{{ $homepageSettings['hero_stat1_number'] ?? '120+' }}</p>
                            <p class="mt-1 text-xs font-semibold uppercase tracking-widest text-slate-300">{{ $homepageSettings['hero_stat1_label'] ?? 'Lots suivis' }}</p>
                        </div>
                        <div>
                            <p class="text-3xl font-black">{{ $homepageSettings['hero_stat2_number'] ?? '0' }}</p>
                            <p class="mt-1 text-xs font-semibold uppercase tracking-widest text-slate-300">{{ $homepageSettings['hero_stat2_label'] ?? 'Frais caches' }}</p>
                        </div>
                        <div>
                            <p class="text-3xl font-black">{{ $homepageSettings['hero_stat3_number'] ?? '48h' }}</p>
                            <p class="mt-1 text-xs font-semibold uppercase tracking-widest text-slate-300">{{ $homepageSettings['hero_stat3_label'] ?? 'Dossier pret' }}</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-white/15 bg-white/12 p-5 shadow-2xl backdrop-blur-xl">
                    <div class="rounded-xl bg-white p-4 text-slate-950">
                        <div class="overflow-hidden rounded-lg">
                            <img
                                src="{{ $getHomepageImageUrl($homepageSettings['hero_promo_image'] ?? null, 'images/promo-parcelle.jpg') }}"
                                alt="Maison moderne et terrain"
                                class="h-56 w-full object-cover bg-slate-200"
                            >
                        </div>
                        <div class="mt-5 flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs font-black uppercase tracking-[0.2em] theme-primary-text">{{ $homepageSettings['hero_promo_badge'] ?? 'PARC-HIM-003' }}</p>
                                <h2 class="mt-2 text-xl font-extrabold">{{ $homepageSettings['hero_promo_title'] ?? 'Parcelle residentielle a Himbi' }}</h2>
                                <p class="mt-2 text-sm leading-6 text-slate-600">{{ $homepageSettings['hero_promo_description'] ?? '400 m2, acces route, quartier residentiel, dossier cadastral disponible.' }}</p>
                            </div>
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-black text-emerald-700">{{ $homepageSettings['hero_promo_status_label'] ?? 'Disponible' }}</span>
                        </div>
                        <div class="mt-5 grid grid-cols-3 gap-3 text-center">
                            <div class="rounded-lg bg-slate-100 p-3">
                                <p class="text-xs text-slate-500">Surface</p>
                                <p class="font-black">{{ $homepageSettings['hero_promo_surface'] ?? '400 m2' }}</p>
                            </div>
                            <div class="rounded-lg bg-slate-100 p-3">
                                <p class="text-xs text-slate-500">Prix</p>
                                <p class="font-black">{{ $homepageSettings['hero_promo_price'] ?? '$25k' }}</p>
                            </div>
                            <div class="rounded-lg bg-slate-100 p-3">
                                <p class="text-xs text-slate-500">Statut</p>
                                <p class="font-black">{{ $homepageSettings['hero_promo_status'] ?? 'Pret' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="border-y border-slate-200 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-7">
            <div class="grid gap-4 text-sm font-bold text-slate-600 md:grid-cols-4">
                @foreach($homepageSettings['features'] ?? ['Verification cadastrale', 'Contrats documentes', 'Paiements suivis', 'Visites organisees'] as $feature)
                    <div class="flex items-center gap-3"><span class="h-2.5 w-2.5 rounded-full theme-primary-bg"></span>{{ $feature }}</div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="parcelles" class="bg-slate-50 py-18 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-10 max-w-2xl">
                <p class="text-sm font-black uppercase tracking-[0.22em] theme-primary-text">{{ $homepageSettings['catalogue_badge'] ?? 'Catalogue public' }}</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">{{ $homepageSettings['catalogue_title'] ?? 'Parcelles disponibles' }}</h2>
                <p class="mt-4 text-slate-600 leading-7">
                    {{ $homepageSettings['catalogue_description'] ?? 'Filtrez par quartier, budget et surface. Chaque fiche vous donne les informations utiles avant une visite.' }}
                </p>
            </div>

            @livewire('showcase.showcase-plots')
        </div>
    </section>

    <section id="garanties" class="bg-white py-18 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
                <div>
                    <p class="text-sm font-black uppercase tracking-[0.22em] theme-primary-text">{{ $homepageSettings['garanties_badge'] ?? 'Pourquoi ImmoPro' }}</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">{{ $homepageSettings['garanties_title'] ?? 'Un achat foncier plus lisible, du premier appel au dernier recu.' }}</h2>
                    <p class="mt-5 text-slate-600 leading-7">
                        {{ $homepageSettings['garanties_description'] ?? 'Notre approche met l\'accent sur les preuves: localisation, disponibilite, statut legal, echeancier et documents de paiement.' }}
                    </p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach($homepageSettings['garanties_items'] ?? [] as $item)
                        <article class="rounded-xl border border-slate-200 bg-slate-50 p-6">
                            <h3 class="font-extrabold text-slate-950">{{ $item['title'] ?? '' }}</h3>
                            <p class="mt-3 text-sm leading-6 text-slate-600">{{ $item['description'] ?? '' }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="py-18 text-white sm:py-20 theme-secondary-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:items-start">
                <div>
                    <p class="text-sm font-black uppercase tracking-[0.22em] theme-primary-text">{{ $homepageSettings['contact_badge'] ?? 'Contact' }}</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $homepageSettings['contact_title'] ?? 'Une parcelle vous interesse?' }}</h2>
                    <p class="mt-4 max-w-xl text-slate-300 leading-7">
                        {{ $homepageSettings['contact_description'] ?? 'Appelez l\'agence ou demandez une visite. Nous vous orientons vers les parcelles compatibles avec votre budget et votre projet.' }}
                    </p>
                </div>
                <div>
                    <div class="mt-8 grid gap-4 sm:grid-cols-3 lg:grid-cols-1">
                        <div class="rounded-xl border border-white/10 bg-white/10 p-5">
                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Adresse</p>
                            <p class="mt-2 font-bold">{{ $homepageSettings['contact_address'] ?? 'Himbi, Goma' }}</p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/10 p-5">
                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Telephone</p>
                            <p class="mt-2 font-bold">{{ $homepageSettings['contact_phone'] ?? '+243 999 999 999' }}</p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/10 p-5">
                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Email</p>
                            <p class="mt-2 font-bold">{{ $homepageSettings['contact_email'] ?? 'contact@immopro.cd' }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-slate-950 mt-12">
                @livewire('showcase.contact-form')
            </div>
        </div>
    </section>
@endsection
