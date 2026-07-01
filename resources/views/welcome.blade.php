@extends('layouts.public')

@section('title', 'Achat de parcelles securise')

@section('content')
    <section id="accueil" class="relative overflow-hidden bg-slate-950 text-white">
        <div class="absolute inset-0">
            <img
                src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1800&q=85"
                alt="Terrain constructible au coucher du soleil"
                class="h-full w-full object-cover opacity-55"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/86 to-slate-950/25"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-24">
            <div class="grid gap-12 lg:grid-cols-[1.05fr_0.95fr] lg:items-end">
                <div class="max-w-3xl">
                    <p class="inline-flex rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.22em] text-teal-100 backdrop-blur">
                        Parcelles verifiees a Goma
                    </p>

                    <h1 class="mt-8 text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl">
                        Achetez une parcelle avec un dossier clair, pas avec des promesses.
                    </h1>

                    <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-200">
                        Consultez des terrains disponibles, comparez les surfaces et lancez une visite avec une agence qui documente les titres, les paiements et chaque etape de la vente.
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="#parcelles" class="inline-flex items-center justify-center rounded-lg bg-teal-500 px-6 py-3.5 text-sm font-extrabold text-slate-950 shadow-lg shadow-teal-950/20 hover:bg-teal-400">
                            Voir les parcelles
                        </a>
                        <a href="#contact" class="inline-flex items-center justify-center rounded-lg border border-white/25 bg-white/10 px-6 py-3.5 text-sm font-extrabold text-white backdrop-blur hover:bg-white/15">
                            Planifier une visite
                        </a>
                    </div>

                    <div class="mt-10 grid max-w-2xl grid-cols-3 gap-4 border-t border-white/15 pt-8">
                        <div>
                            <p class="text-3xl font-black">120+</p>
                            <p class="mt-1 text-xs font-semibold uppercase tracking-widest text-slate-300">Lots suivis</p>
                        </div>
                        <div>
                            <p class="text-3xl font-black">0</p>
                            <p class="mt-1 text-xs font-semibold uppercase tracking-widest text-slate-300">Frais caches</p>
                        </div>
                        <div>
                            <p class="text-3xl font-black">48h</p>
                            <p class="mt-1 text-xs font-semibold uppercase tracking-widest text-slate-300">Dossier pret</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-white/15 bg-white/12 p-5 shadow-2xl backdrop-blur-xl">
                    <div class="rounded-xl bg-white p-4 text-slate-950">
                        <div class="overflow-hidden rounded-lg">
                            <img
                                src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1200&q=85"
                                alt="Maison moderne et terrain"
                                class="h-56 w-full object-cover"
                            >
                        </div>
                        <div class="mt-5 flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs font-black uppercase tracking-[0.2em] text-teal-700">PARC-HIM-003</p>
                                <h2 class="mt-2 text-xl font-extrabold">Parcelle residentielle a Himbi</h2>
                                <p class="mt-2 text-sm leading-6 text-slate-600">400 m2, acces route, quartier residentiel, dossier cadastral disponible.</p>
                            </div>
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-black text-emerald-700">Disponible</span>
                        </div>
                        <div class="mt-5 grid grid-cols-3 gap-3 text-center">
                            <div class="rounded-lg bg-slate-100 p-3">
                                <p class="text-xs text-slate-500">Surface</p>
                                <p class="font-black">400 m2</p>
                            </div>
                            <div class="rounded-lg bg-slate-100 p-3">
                                <p class="text-xs text-slate-500">Prix</p>
                                <p class="font-black">$25k</p>
                            </div>
                            <div class="rounded-lg bg-slate-100 p-3">
                                <p class="text-xs text-slate-500">Statut</p>
                                <p class="font-black">Pret</p>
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
                <div class="flex items-center gap-3"><span class="h-2.5 w-2.5 rounded-full bg-teal-600"></span>Verification cadastrale</div>
                <div class="flex items-center gap-3"><span class="h-2.5 w-2.5 rounded-full bg-teal-600"></span>Contrats documentes</div>
                <div class="flex items-center gap-3"><span class="h-2.5 w-2.5 rounded-full bg-teal-600"></span>Paiements suivis</div>
                <div class="flex items-center gap-3"><span class="h-2.5 w-2.5 rounded-full bg-teal-600"></span>Visites organisees</div>
            </div>
        </div>
    </section>

    <section id="parcelles" class="bg-slate-50 py-18 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-10 max-w-2xl">
                <p class="text-sm font-black uppercase tracking-[0.22em] text-teal-700">Catalogue public</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">Parcelles disponibles</h2>
                <p class="mt-4 text-slate-600 leading-7">
                    Filtrez par quartier, budget et surface. Chaque fiche vous donne les informations utiles avant une visite.
                </p>
            </div>

            @livewire('showcase.showcase-plots')
        </div>
    </section>

    <section id="garanties" class="bg-white py-18 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
                <div>
                    <p class="text-sm font-black uppercase tracking-[0.22em] text-teal-700">Pourquoi ImmoPro</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">Un achat foncier plus lisible, du premier appel au dernier recu.</h2>
                    <p class="mt-5 text-slate-600 leading-7">
                        Notre approche met l'accent sur les preuves: localisation, disponibilite, statut legal, echeancier et documents de paiement.
                    </p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <article class="rounded-xl border border-slate-200 bg-slate-50 p-6">
                        <h3 class="font-extrabold text-slate-950">Dossier clair</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600">Les informations importantes sont rassemblees avant la decision d'achat.</p>
                    </article>
                    <article class="rounded-xl border border-slate-200 bg-slate-50 p-6">
                        <h3 class="font-extrabold text-slate-950">Prix transparent</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600">Le prix catalogue, les avances et les tranches restent faciles a suivre.</p>
                    </article>
                    <article class="rounded-xl border border-slate-200 bg-slate-50 p-6">
                        <h3 class="font-extrabold text-slate-950">Equipe terrain</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600">Les visites et controles physiques sont organises avec les agents de l'agence.</p>
                    </article>
                    <article class="rounded-xl border border-slate-200 bg-slate-50 p-6">
                        <h3 class="font-extrabold text-slate-950">Suivi client</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600">Les clients gardent une trace des operations, recus et prochaines etapes.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="bg-slate-950 py-18 text-white sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:items-start">
                <div>
                    <p class="text-sm font-black uppercase tracking-[0.22em] text-teal-300">Contact</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Une parcelle vous interesse?</h2>
                    <p class="mt-4 max-w-xl text-slate-300 leading-7">
                        Appelez l'agence ou demandez une visite. Nous vous orientons vers les parcelles compatibles avec votre budget et votre projet.
                    </p>
                </div>
                    <div class="mt-8 grid gap-4 sm:grid-cols-3 lg:grid-cols-1">
                        <div class="rounded-xl border border-white/10 bg-white/10 p-5">
                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Adresse</p>
                            <p class="mt-2 font-bold">Himbi, Goma</p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/10 p-5">
                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Telephone</p>
                            <p class="mt-2 font-bold">+243 999 999 999</p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/10 p-5">
                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Email</p>
                            <p class="mt-2 font-bold">contact@immopro.cd</p>
                        </div>
                    </div>
                </div>
                <div class="text-slate-950">
                    @livewire('showcase.contact-form')
                </div>
            </div>
        </div>
    </section>
@endsection
