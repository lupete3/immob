<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }} — ImmoAgency</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        (function () {
            const theme = localStorage.getItem('theme') || 'light';
            if (theme === 'system') {
                const isDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                document.documentElement.setAttribute('data-bs-theme', isDark ? 'dark' : 'light');
            } else {
                document.documentElement.setAttribute('data-bs-theme', theme);
            }
        })();
    </script>

    <style>
        :root {
            --p-primary: #198754;
            --p-sidebar: #1a2c1a;
            --p-sidebar-txt: #a0c2a0;
            --p-bg: #f5f9f5;
            --p-success: #198754;
            --p-danger: #ea5455;
            --p-warning: #ffab00;
            --p-info: #00cfe8;
            --p-card-bg: #ffffff;
            --p-topbar-bg: #ffffff;
            --p-border: #e0e0e0;
        }

        [data-bs-theme="dark"] {
            --p-bg: #131414;
            --p-card-bg: #1c1d1d;
            --p-topbar-bg: #1c1d1d;
            --p-border: #2b2c2c;
            --p-sidebar: #0f1010;
        }

        body {
            font-family: 'Public Sans', sans-serif;
            background: var(--p-bg);
            color: var(--bs-body-color);
            font-size: .9375rem;
        }

        a {
            text-decoration: none;
        }

        a:hover {
            text-decoration: none;
        }

        /* Rebranding Primary */
        .btn-primary {
            background-color: var(--p-primary) !important;
            border-color: var(--p-primary) !important;
            color: #fff !important;
        }

        .btn-primary:hover,
        .btn-primary:focus,
        .btn-primary:active {
            background-color: #157347 !important;
            border-color: #157347 !important;
        }

        .btn-outline-primary {
            color: var(--p-primary) !important;
            border-color: var(--p-primary) !important;
        }

        .btn-outline-primary:hover,
        .btn-outline-primary:focus,
        .btn-outline-primary:active {
            background-color: var(--p-primary) !important;
            border-color: var(--p-primary) !important;
            color: #fff !important;
        }

        .bg-primary {
            background-color: var(--p-primary) !important;
        }

        .text-primary {
            color: var(--p-primary) !important;
        }

        .border-primary {
            border-color: var(--p-primary) !important;
        }

        .nav-pills .nav-link.active,
        .nav-pills .show>.nav-link {
            background-color: var(--p-primary) !important;
        }

        .form-check-input:checked {
            background-color: var(--p-primary) !important;
            border-color: var(--p-primary) !important;
        }

        .list-group-item.active {
            background-color: var(--p-primary) !important;
            border-color: var(--p-primary) !important;
        }

        .dropdown-item.active,
        .dropdown-item:active {
            background-color: var(--p-primary) !important;
        }

        .page-link {
            color: var(--p-primary) !important;
        }

        .page-item.active .page-link {
            background-color: var(--p-primary) !important;
            border-color: var(--p-primary) !important;
            color: #fff !important;
        }

        /* Sidebar */
        #sidebar {
            width: 260px;
            height: 100vh;
            background: var(--p-sidebar);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030;
            display: flex;
            flex-direction: column;
            transition: transform .3s ease;
            overflow-y: hidden;
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        .sidebar-brand h5 {
            color: #fff;
            font-weight: 700;
            font-size: 1.1rem;
            margin: 0;
        }

        .sidebar-brand small {
            color: var(--p-sidebar-txt);
            font-size: .73rem;
        }

        .sidebar-section {
            padding: .35rem 1.25rem .15rem;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .3);
        }

        .sidebar-item a {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .52rem 1.25rem;
            color: var(--p-sidebar-txt);
            text-decoration: none;
            font-size: .875rem;
            transition: all .2s;
            position: relative;
        }

        .sidebar-item a .bi {
            font-size: 1.05rem;
            width: 1.2rem;
            text-align: center;
        }

        .sidebar-menu::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-menu::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar-menu::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }

        .sidebar-menu:hover::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
        }

        .sidebar-item a:hover,
        .sidebar-item a.active {
            color: #fff;
            background: rgba(255, 255, 255, .06);
        }

        .sidebar-item a.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: var(--p-primary);
            border-radius: 0 3px 3px 0;
        }

        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255, 255, 255, .08);
        }

        /* Topbar */
        #topbar {
            margin-left: 260px;
            background: var(--p-topbar-bg);
            height: 64px;
            border-bottom: 1px solid var(--p-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1020;
            box-shadow: 0 1px 8px rgba(0, 0, 0, .06);
        }

        /* Content */
        #main-content {
            margin-left: 260px;
            padding: 1.5rem;
            min-height: 100vh;
        }

        /* Cards */
        .card {
            background-color: var(--p-card-bg);
            border: none;
            box-shadow: 0 2px 6px rgba(0, 0, 0, .12);
            border-radius: .75rem;
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--p-border);
            font-weight: 600;
            padding: .85rem 1.25rem;
        }

        /* Stat cards */
        .stat-card {
            border-radius: .75rem;
            color: #fff;
            padding: 1.25rem 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .stat-card .stat-icon {
            font-size: 2.5rem;
            opacity: .2;
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
        }

        .stat-card h3 {
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0;
        }

        .stat-card p {
            font-size: .82rem;
            margin: 0;
            opacity: .85;
        }

        /* Quick sale button */
        .btn-quick-sale {
            background: linear-gradient(135deg, var(--p-primary), #157347);
            color: #fff;
            font-size: 1rem;
            font-weight: 600;
            padding: .75rem 1.5rem;
            border-radius: .5rem;
            box-shadow: 0 4px 18px rgba(25, 135, 84, .4);
            border: none;
            transition: transform .15s, box-shadow .15s;
        }

        .btn-quick-sale:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 24px rgba(25, 135, 84, 0.5);
            color: #fff;
        }

        /* POS */
        .pos-results {
            max-height: 320px;
            overflow-y: auto;
            border-radius: .5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .15);
            z-index: 100;
            position: absolute;
            width: 100%;
            background: var(--p-card-bg);
            border: 1px solid var(--p-border);
        }

        .pos-item {
            cursor: pointer;
            padding: .6rem 1rem;
            transition: background .12s;
            border-bottom: 1px solid var(--p-border);
        }

        .pos-item:hover {
            background: var(--p-bg);
        }

        /* Badges domain */
        .badge-low-stock {
            background: #fff3cd;
            color: #664d03;
            border: 1px solid #ffc107;
            font-size: .75rem;
        }

        .badge-out-stock {
            background: #f8d7da;
            color: #842029;
            border: 1px solid #dc3545;
            font-size: .75rem;
        }

        .badge-expiry {
            background: #fde8d8;
            color: #7e3a0d;
            border: 1px solid #fd7e14;
            font-size: .75rem;
        }

        /* Sidebar overlay (mobile) */
        #sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .45);
            z-index: 1025;
            backdrop-filter: blur(2px);
        }

        #sidebar-overlay.show {
            display: block;
        }

        /* Responsive */
        @media(max-width:991.98px) {
            #sidebar {
                transform: translateX(-100%);
            }

            #sidebar.shown {
                transform: translateX(0);
            }

            #topbar,
            #main-content {
                margin-left: 0;
            }
        }

        /* Livewire loading dim */
        [wire\:loading] {
            opacity: .65;
            pointer-events: none;
        }
    </style>

    @livewireStyles
    @stack('styles')
</head>

<body>

    <!-- ═══ SIDEBAR OVERLAY (mobile) ═══ -->
    <div id="sidebar-overlay"></div>

    <!-- ═══ SIDEBAR ═══ -->
    <nav id="sidebar">
        <div class="sidebar-brand">
            <h5><i class="bi bi-building-fill me-2" style="color:var(--p-primary)"></i>ImmoAgency</h5>
            @isset($currentAgency)
                <small>{{ $currentAgency->name }}</small>
            @endisset
        </div>

        <div class="sidebar-menu flex-grow-1 overflow-auto py-2">
            @isset($currentUser)
                @if(!$currentUser->isSuperAdmin())
                    <div class="sidebar-section">{{ __('app.main') }}</div>
                    <div class="sidebar-item">
                        <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>
                            <i class="bi bi-speedometer2"></i>{{ __('app.dashboard') }}
                        </a>
                    </div>

                    @if($currentUser->canManageFinances())
                        <div class="sidebar-section mt-2">Gestion</div>
                        <div class="sidebar-item">
                            <a href="{{ route('admin.contact-messages') }}" @class(['active' => request()->routeIs('admin.contact-messages')])>
                                <i class="bi bi-envelope"></i>Messages
                            </a>
                        </div>
                        <div class="sidebar-item">
                            <a href="{{ route('admin.receivables') }}" @class(['active' => request()->routeIs('admin.receivables')])>
                                <i class="bi bi-cash-coin"></i>Créances
                            </a>
                        </div>
                        <div class="sidebar-item">
                            <a href="{{ route('admin.finances') }}" @class(['active' => request()->routeIs('admin.finances')])>
                                <i class="bi bi-wallet2"></i>Finances
                            </a>
                        </div>
                    @endif

                    @if($currentUser->canManageUsers())
                        <div class="sidebar-section mt-2">{{ __('app.admin') }}</div>
                        <div class="sidebar-item">
                            <a href="{{ route('users.index') }}" @class(['active' => request()->routeIs('users.*')])>
                                <i class="bi bi-people"></i>{{ __('app.users') }}
                            </a>
                        </div>
                        <div class="sidebar-item">
                            <a href="{{ route('settings.company') }}" @class(['active' => request()->routeIs('settings.company')])>
                                <i class="bi bi-gear-fill"></i>{{ __('app.settings') }}
                            </a>
                        </div>
                    @endif
                @endif

                @if($currentUser->isSuperAdmin())
                    <div class="sidebar-section mt-2">Master</div>
                    <div class="sidebar-item">
                        <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>
                            <i class="bi bi-speedometer2"></i>{{ __('app.master_dashboard') }}
                        </a>
                    </div>
                    <div class="sidebar-item">
                        <a href="{{ route('admin.agencies') }}" @class(['active' => request()->routeIs('admin.agencies')])>
                            <i class="bi bi-buildings"></i>{{ __('agencies.title') }}
                        </a>
                    </div>
                    <div class="sidebar-item">
                        <a href="{{ route('admin.homepage-settings') }}" @class(['active' => request()->routeIs('admin.homepage-settings')])>
                            <i class="bi bi-palette"></i>Personnalisation
                        </a>
                    </div>
                @endif
            @endisset
        </div>

        <div class="sidebar-footer">
            <span style="color:rgba(255,255,255,.3);font-size:.68rem;">v1.0.0 — ImmoAgency</span>
        </div>
    </nav>

    <!-- ═══ TOPBAR ═══ -->
    <header id="topbar">
        {{-- Bouton burger (mobile) --}}
        <button id="sidebar-toggle" class="btn btn-sm d-lg-none p-1 me-2" type="button" aria-label="Menu">
            <i class="bi bi-list fs-4"></i>
        </button>

        <div class="d-flex align-items-center justify-content-end gap-3 ms-auto">
            <div class="d-flex gap-1 me-2 divider-end pe-3 border-end">
                @foreach(['fr' => ['🇫🇷', 'FR'], 'en' => ['🇬🇧', 'EN'], 'sw' => ['🇹🇿', 'SW']] as $loc => $info)
                    <a href="{{ route('locale.switch', $loc) }}"
                        class="btn btn-sm {{ app()->getLocale() === $loc ? 'btn-primary' : 'btn-outline-secondary' }}"
                        style="font-size:.68rem;padding:.2rem .45rem;">
                        <span class="d-inline">{{ $info[0] }}</span>
                        <span class="d-none d-sm-inline ms-1">{{ $info[1] }}</span>
                    </a>
                @endforeach
            </div>

            @php
                $unread = 0; // Prêt pour le futur module de notifications scolaires
            @endphp
            <div class="dropdown">
                <button class="btn position-relative p-1" data-bs-toggle="dropdown"
                    aria-label="{{ __('app.notifications') }}">
                    <i class="bi bi-bell fs-5"></i>
                    @if($unread > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                            style="font-size:.58rem">
                            {{ min($unread, 99) }}{{ $unread > 99 ? '+' : '' }}
                        </span>
                    @endif
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow"
                    style="width:320px;max-height:400px;overflow-y:auto;">
                    <li>
                        <h6 class="dropdown-header fw-bold">{{ __('app.recent_alerts') }} ({{ $unread }})</h6>
                    </li>
                    @if($unread === 0)
                        <li><span class="dropdown-item text-center text-muted py-3 small"><i
                                    class="bi bi-check-circle me-1"></i>{{ __('app.no_recent_alerts') }}</span></li>
                    @endif
                    @if($unread === 0)
                        <li><span class="dropdown-item text-center text-muted py-3 small"><i
                                    class="bi bi-check-circle me-1"></i>{{ __('app.no_recent_alerts') }}</span></li>
                    @endif
                </ul>
            </div>

            <div class="dropdown">
                <button class="btn d-flex align-items-center gap-2 p-1" data-bs-toggle="dropdown">
                    <div
                        style="width:34px;height:34px;background:var(--p-primary);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.82rem;flex-shrink:0;">
                        {{ auth()->user()?->initials() ?? '?' }}
                    </div>
                    <div class="d-none d-sm-block text-start lh-sm">
                        <div style="font-weight:600;font-size:.875rem;">{{ auth()->user()?->name }}</div>
                        <div style="font-size:.73rem;color:#6c757d;">
                            {{ auth()->user()?->role ? auth()->user()->role->displayName() : '—' }}
                        </div>
                    </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><a class="dropdown-item" href="{{ route('settings.profile') }}"><i
                                class="bi bi-person me-2"></i>{{ __('app.profile') }}</a></li>
                    @if(auth()->user()->isDirecteur())
                        <li><a class="dropdown-item" href="{{ route('settings.company') }}"><i
                                    class="bi bi-building me-2"></i>{{ __('app.company_title') }}</a></li>
                    @endif
                    <li>
                        <hr class="dropdown-divider m-1">
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>{{ __('app.logout') }}
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <!-- ═══ CONTENT ═══ -->
    <main id="main-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible d-flex align-items-center mb-3">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible d-flex align-items-center mb-3">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{ $slot }}
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        // Auto-dismiss alerts
        setTimeout(() => {
            document.querySelectorAll('.alert-dismissible').forEach(el => {
                bootstrap.Alert.getOrCreateInstance(el)?.close();
            });
        }, 4500);

        // Mobile sidebar toggle
        (function () {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const toggle  = document.getElementById('sidebar-toggle');

            function openSidebar() {
                sidebar.classList.add('shown');
                overlay.classList.add('show');
                document.body.style.overflow = 'hidden';
            }

            function closeSidebar() {
                sidebar.classList.remove('shown');
                overlay.classList.remove('show');
                document.body.style.overflow = '';
            }

            if (toggle) {
                toggle.addEventListener('click', function () {
                    sidebar.classList.contains('shown') ? closeSidebar() : openSidebar();
                });
            }

            if (overlay) {
                overlay.addEventListener('click', closeSidebar);
            }

            // Close sidebar on link click (mobile)
            sidebar.querySelectorAll('.sidebar-item a').forEach(function (link) {
                link.addEventListener('click', closeSidebar);
            });

            // Close sidebar on resize past breakpoint
            window.addEventListener('resize', function () {
                if (window.innerWidth >= 992) closeSidebar();
            });
        })();
    </script>
    @stack('scripts')
    @livewireScripts
</body>

</html>
