<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ImmoPro') | {{ config('app.name', 'Gestion Immobiliere') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        .site-shell {
            background:
                radial-gradient(circle at top left, rgba(20, 184, 166, .10), transparent 32rem),
                linear-gradient(180deg, #f8fafc 0%, #ffffff 46%, #f8fafc 100%);
        }
    </style>
</head>
<body class="site-shell antialiased min-h-screen text-slate-900 flex flex-col">
    <header class="sticky top-0 z-50 border-b border-white/70 bg-white/85 backdrop-blur-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-18 items-center justify-between gap-6 py-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-lg bg-slate-950 text-white font-black">IP</span>
                    <span>
                        <span class="block text-lg font-extrabold tracking-tight text-slate-950">ImmoPro</span>
                        <span class="block text-[11px] font-semibold uppercase tracking-[0.18em] text-teal-700">Foncier securise</span>
                    </span>
                </a>

                <nav class="hidden lg:flex items-center gap-7 text-sm font-semibold text-slate-600">
                    <a href="{{ route('home') }}#accueil" class="hover:text-slate-950">Accueil</a>
                    <a href="{{ route('home') }}#parcelles" class="hover:text-slate-950">Parcelles</a>
                    <a href="{{ route('home') }}#garanties" class="hover:text-slate-950">Garanties</a>
                    <a href="{{ route('home') }}#contact" class="hover:text-slate-950">Contact</a>
                </nav>

                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-lg bg-slate-950 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-slate-800">
                            Espace gestion
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex text-sm font-bold text-slate-700 hover:text-slate-950">
                            Connexion
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-lg bg-teal-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-teal-700">
                            Creer une agence
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-slate-950 text-slate-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid gap-10 md:grid-cols-[1.4fr_1fr_1fr_1fr]">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 place-items-center rounded-lg bg-white text-slate-950 font-black">IP</span>
                        <span class="text-xl font-extrabold text-white">ImmoPro</span>
                    </div>
                    <p class="mt-4 max-w-sm text-sm leading-6 text-slate-400">
                        Vitrine et outil de gestion pour agences immobilieres: parcelles verifiees, ventes suivies et paiements documentes.
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-widest text-white">Navigation</h3>
                    <div class="mt-4 space-y-3 text-sm">
                        <a href="{{ route('home') }}#parcelles" class="block hover:text-white">Nos parcelles</a>
                        <a href="{{ route('home') }}#garanties" class="block hover:text-white">Nos garanties</a>
                        <a href="{{ route('home') }}#contact" class="block hover:text-white">Contact</a>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-widest text-white">Agence</h3>
                    <div class="mt-4 space-y-3 text-sm text-slate-400">
                        <p>Goma, Nord-Kivu</p>
                        <p>+243 999 999 999</p>
                        <p>contact@immopro.cd</p>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-widest text-white">Confiance</h3>
                    <p class="mt-4 text-sm leading-6 text-slate-400">
                        Chaque parcelle publiee est presentee avec localisation, statut et dossier de vente clair.
                    </p>
                </div>
            </div>

            <div class="mt-10 flex flex-col gap-3 border-t border-slate-800 pt-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} ImmoPro. Tous droits reserves.</p>
                <p>Plateforme immobiliere pour professionnels du foncier.</p>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
