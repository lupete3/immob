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

        :root {
            --theme-primary: {{ $homepageSettings['primary_color'] ?? '#14b8a6' }};
            --theme-secondary: {{ $homepageSettings['secondary_color'] ?? '#0f172a' }};
            --theme-header-bg: {{ $homepageSettings['header_bg_color'] ?? '#ffffff' }};
            --theme-header-text: {{ $homepageSettings['header_text_color'] ?? '#0f172a' }};
            --theme-footer-bg: {{ $homepageSettings['footer_bg_color'] ?? '#0f172a' }};
            --theme-footer-text: {{ $homepageSettings['footer_text_color'] ?? '#cbd5e1' }};
        }
        
        .theme-primary-bg { background-color: var(--theme-primary) !important; }
        .theme-primary-text { color: var(--theme-primary) !important; }
        .theme-primary-border { border-color: var(--theme-primary) !important; }
        
        .theme-secondary-bg { background-color: var(--theme-secondary) !important; }
        .theme-secondary-text { color: var(--theme-secondary) !important; }
        
        header.theme-header {
            background-color: var(--theme-header-bg) !important;
            color: var(--theme-header-text) !important;
            border-bottom-color: rgba(0, 0, 0, 0.08) !important;
        }
        header.theme-header a:not(.theme-primary-bg), 
        header.theme-header nav a, 
        header.theme-header span:not(.theme-primary-bg) {
            color: var(--theme-header-text) !important;
        }
        header.theme-header a:hover {
            opacity: 0.8;
        }
        
        footer.theme-footer {
            background-color: var(--theme-footer-bg) !important;
            color: var(--theme-footer-text) !important;
        }
        footer.theme-footer h3, 
        footer.theme-footer span:not(.theme-primary-bg), 
        footer.theme-footer p {
            color: var(--theme-footer-text) !important;
        }
        footer.theme-footer a {
            color: var(--theme-footer-text) !important;
            opacity: 0.8;
        }
        footer.theme-footer a:hover {
            opacity: 1;
        }
    </style>
</head>
<body class="site-shell antialiased min-h-screen text-slate-900 flex flex-col">
    <header class="sticky top-0 z-50 border-b border-white/70 backdrop-blur-xl theme-header">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-18 items-center justify-between gap-6 py-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-lg text-white font-black theme-primary-bg">{{ $homepageSettings['header_logo_text'] ?? 'IP' }}</span>
                    <span>
                        <span class="block text-lg font-extrabold tracking-tight">{{ $homepageSettings['header_title'] ?? 'ImmoPro' }}</span>
                        <span class="block text-[11px] font-semibold uppercase tracking-[0.18em] theme-primary-text">{{ $homepageSettings['header_subtitle'] ?? 'Foncier securise' }}</span>
                    </span>
                </a>

                <nav class="hidden lg:flex items-center gap-7 text-sm font-semibold text-slate-600">
                    <a href="{{ route('home') }}#accueil" class="hover:text-slate-950">{{ $homepageSettings['header_nav_home'] ?? 'Accueil' }}</a>
                    <a href="{{ route('home') }}#parcelles" class="hover:text-slate-950">{{ $homepageSettings['header_nav_plots'] ?? 'Parcelles' }}</a>
                    <a href="{{ route('home') }}#garanties" class="hover:text-slate-950">{{ $homepageSettings['header_nav_features'] ?? 'Garanties' }}</a>
                    <a href="{{ route('home') }}#contact" class="hover:text-slate-950">{{ $homepageSettings['header_nav_contact'] ?? 'Contact' }}</a>
                </nav>

                {{-- Mobile hamburger --}}
                <button id="public-menu-toggle" class="lg:hidden inline-flex items-center justify-center rounded-lg p-2 text-slate-700 hover:bg-slate-100" type="button" aria-label="Menu">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                    </svg>
                </button>

                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-lg bg-slate-950 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-slate-800">
                            Espace gestion
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex text-sm font-bold text-slate-700 hover:text-slate-950">
                            Connexion
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-lg px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:opacity-90 theme-primary-bg">
                            Creer une agence
                        </a>
                    @endauth
                </div>
            </div>

            {{-- Mobile menu dropdown --}}
            <nav id="public-mobile-menu" class="hidden lg:hidden border-t border-slate-200 bg-white pb-4">
                <div class="flex flex-col gap-1 px-4 pt-3 text-sm font-semibold text-slate-700">
                    <a href="{{ route('home') }}#accueil" class="rounded-lg px-3 py-2.5 hover:bg-slate-100">{{ $homepageSettings['header_nav_home'] ?? 'Accueil' }}</a>
                    <a href="{{ route('home') }}#parcelles" class="rounded-lg px-3 py-2.5 hover:bg-slate-100">{{ $homepageSettings['header_nav_plots'] ?? 'Parcelles' }}</a>
                    <a href="{{ route('home') }}#garanties" class="rounded-lg px-3 py-2.5 hover:bg-slate-100">{{ $homepageSettings['header_nav_features'] ?? 'Garanties' }}</a>
                    <a href="{{ route('home') }}#contact" class="rounded-lg px-3 py-2.5 hover:bg-slate-100">{{ $homepageSettings['header_nav_contact'] ?? 'Contact' }}</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-lg bg-slate-950 px-3 py-2.5 text-center text-white hover:bg-slate-800">Espace gestion</a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg px-3 py-2.5 hover:bg-slate-100">Connexion</a>
                        <a href="{{ route('register') }}" class="rounded-lg px-3 py-2.5 text-center text-white hover:opacity-90 theme-primary-bg">Creer une agence</a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 theme-footer">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid gap-10 md:grid-cols-[1.4fr_1fr_1fr_1fr]">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 place-items-center rounded-lg text-white font-black theme-primary-bg">{{ $homepageSettings['footer_logo_text'] ?? 'IP' }}</span>
                        <span class="text-xl font-extrabold">{{ $homepageSettings['footer_title'] ?? 'ImmoPro' }}</span>
                    </div>
                    <p class="mt-4 max-w-sm text-sm leading-6">
                        {{ $homepageSettings['footer_description'] ?? 'Vitrine et outil de gestion pour agences immobilieres: parcelles verifiees, ventes suivies et paiements documentes.' }}
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-widest">Navigation</h3>
                    <div class="mt-4 space-y-3 text-sm">
                        <a href="{{ route('home') }}#parcelles" class="block hover:opacity-100">Nos parcelles</a>
                        <a href="{{ route('home') }}#garanties" class="block hover:opacity-100">Nos garanties</a>
                        <a href="{{ route('home') }}#contact" class="block hover:opacity-100">Contact</a>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-widest">Agence</h3>
                    <div class="mt-4 space-y-3 text-sm">
                        <p>{{ $homepageSettings['footer_address'] ?? 'Goma, Nord-Kivu' }}</p>
                        <p>{{ $homepageSettings['footer_phone'] ?? '+243 999 999 999' }}</p>
                        <p>{{ $homepageSettings['footer_email'] ?? 'contact@immopro.cd' }}</p>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-widest">Confiance</h3>
                    <p class="mt-4 text-sm leading-6">
                        Chaque parcelle publiee est presentee avec localisation, statut et dossier de vente clair.
                    </p>
                </div>
            </div>

            <div class="mt-10 flex flex-col gap-3 border-t border-slate-800 pt-6 text-xs sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} {{ $homepageSettings['footer_copyright'] ?? 'ImmoPro. Tous droits reserves.' }}</p>
                <p>Plateforme immobiliere pour professionnels du foncier.</p>
            </div>
        </div>
    </footer>

    @livewireScripts

    <script>
        // Mobile menu toggle
        (function () {
            const toggle = document.getElementById('public-menu-toggle');
            const menu   = document.getElementById('public-mobile-menu');

            if (toggle && menu) {
                toggle.addEventListener('click', function () {
                    menu.classList.toggle('hidden');
                    const icon = toggle.querySelector('svg');
                    if (menu.classList.contains('hidden')) {
                        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />';
                    } else {
                        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />';
                    }
                });

                // Close on link click
                menu.querySelectorAll('a').forEach(function (link) {
                    link.addEventListener('click', function () {
                        menu.classList.add('hidden');
                        toggle.querySelector('svg').innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />';
                    });
                });
            }
        })();
    </script>
</body>
</html>
