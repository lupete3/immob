<div>
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">{{ __('app.master_dashboard') }}</h4>
            <small class="text-muted">{{ __('app.platform_overview') }}</small>
        </div>
    </div>

    {{-- Stats globales --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg,#696cff,#5558e3);">
                <i class="bi bi-buildings stat-icon"></i>
                <p>{{ __('agencies.total') }}</p>
                <h3>{{ $totalAgencies }}</h3>
                <small>{{ $activeAgencies }} {{ __('agencies.active_count') }}</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg,#198754,#1a6b3f);">
                <i class="bi bi-check-circle stat-icon"></i>
                <p>{{ __('agencies.status.active') }}</p>
                <h3>{{ $activeAgencies }}</h3>
                <small>{{ __('agencies.active_subs') }}</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg,#ffab00,#cc8800);">
                <i class="bi bi-hourglass-split stat-icon"></i>
                <p>{{ __('agencies.status.trial') }}</p>
                <h3>{{ $trialAgencies }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg,#ea5455,#c0392b);">
                <i class="bi bi-x-circle stat-icon"></i>
                <p>{{ __('agencies.status.expired') }}</p>
                <h3>{{ $expiredAgencies }}</h3>
                <small>{{ $inactiveAgencies }} {{ __('agencies.status.inactive') }}</small>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Agences récentes --}}
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title m-0">{{ __('agencies.recent') }}</h5>
                    <a href="{{ route('admin.agencies') }}" class="btn btn-sm btn-outline-primary">{{ __('app.view_all') }}</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">{{ __('agencies.name') }}</th>
                                <th>{{ __('agencies.subscription') }}</th>
                                <th>{{ __('agencies.expires') }}</th>
                                <th class="pe-3">{{ __('app.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAgencies as $agency)
                                <tr>
                                    <td class="ps-3 fw-semibold">{{ $agency->name }}</td>
                                    <td>
                                        @php
                                            $cls = match($agency->subscription_status) {
                                                'active'   => 'bg-success-subtle text-success',
                                                'trial'    => 'bg-warning-subtle text-warning',
                                                'expired'  => 'bg-danger-subtle text-danger',
                                                default    => 'bg-secondary-subtle text-secondary',
                                            };
                                        @endphp
                                        <span class="badge {{ $cls }}">{{ __('agencies.status.' . $agency->subscription_status) }}</span>
                                    </td>
                                    <td>{{ $agency->subscription_ends_at?->format('d/m/Y') ?? '—' }}</td>
                                    <td class="pe-3">
                                        <a href="{{ route('admin.agencies') }}" class="btn btn-xs btn-outline-secondary py-0 px-2">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-4 text-muted">{{ __('agencies.no_schools') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Abonnements expirant bientôt --}}
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title m-0">
                        <i class="bi bi-clock-history text-warning me-2"></i>{{ __('agencies.expiring_soon') }}
                    </h5>
                </div>
                <div class="card-body py-2">
                    @forelse($expiringSoon as $agency)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <div class="fw-semibold" style="font-size:.88rem;">{{ $agency->name }}</div>
                                <small class="text-warning">{{ $agency->subscription_ends_at?->diffForHumans() }}</small>
                            </div>
                            <span class="badge bg-warning-subtle text-warning">
                                {{ $agency->subscription_ends_at?->format('d/m/Y') }}
                            </span>
                        </div>
                    @empty
                        <p class="text-center text-muted py-3 small mb-0">
                            <i class="bi bi-check-circle-fill text-success me-1"></i>{{ __('agencies.none_expiring') }}
                        </p>
                    @endforelse
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body text-center py-3">
                    <i class="bi bi-people-fill fs-1 text-primary opacity-50"></i>
                    <h4 class="fw-bold mt-2">{{ $totalUsers }}</h4>
                    <p class="text-muted small mb-0">{{ __('app.total_users_platform') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>