<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">{{ __('agencies.title') }}</h4>
            <p class="text-muted small mb-0">{{ __('agencies.subtitle') }}</p>
        </div>
        <button wire:click="create" class="btn btn-primary d-flex align-items-center gap-2">
            <i class="bi bi-plus-lg"></i> {{ __('agencies.add') }}
        </button>
    </div>

    {{-- Barre de recherche --}}
    <div class="card mb-3">
        <div class="card-body py-2">
            <div class="input-group" style="max-width:350px;">
                <span class="input-group-text bg-transparent border-end-0"><i
                        class="bi bi-search text-muted"></i></span>
                <input wire:model.live.debounce.300ms="search" type="text" class="form-control border-start-0"
                    placeholder="{{ __('agencies.search_placeholder') }}">
            </div>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">{{ __('agencies.name') }}</th>
                        <th>{{ __('agencies.contact') }}</th>
                        <th>{{ __('agencies.subscription') }}</th>
                        <th>{{ __('agencies.expires') }}</th>
                        <th class="text-end pe-3">{{ __('app.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($agencies as $agency)
                        <tr>
                            <td class="ps-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center"
                                        style="width:40px;height:40px;flex-shrink:0;">
                                        <i class="bi bi-building fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">{{ $agency->name }}</div>
                                        <small class="text-muted">{{ $agency->address ?? '—' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small"><i class="bi bi-envelope me-1 text-muted"></i>{{ $agency->email ?: '—' }}
                                </div>
                                <div class="small"><i
                                        class="bi bi-telephone me-1 text-muted"></i>{{ $agency->phone ?: '—' }}</div>
                            </td>
                            <td>
                                @php
                                    $cls = match ($agency->subscription_status) {
                                        'active' => 'bg-success-subtle text-success',
                                        'trial' => 'bg-warning-subtle text-warning',
                                        'inactive' => 'bg-secondary-subtle text-secondary',
                                        'expired' => 'bg-danger-subtle text-danger',
                                        default => 'bg-secondary-subtle text-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $cls }} rounded-pill px-3">
                                    {{ __('agencies.status.' . $agency->subscription_status) }}
                                </span>
                            </td>
                            <td>{{ $agency->subscription_ends_at?->format('d/m/Y') ?? __('agencies.unlimited') }}</td>
                            <td class="text-end pe-3">
                                <button wire:click="toggleStatus({{ $agency->id }})"
                                    class="btn btn-sm {{ $agency->subscription_status === 'active' ? 'btn-outline-warning' : 'btn-outline-success' }} me-1"
                                    title="{{ $agency->subscription_status === 'active' ? __('agencies.deactivate') : __('agencies.activate') }}">
                                    <i
                                        class="bi {{ $agency->subscription_status === 'active' ? 'bi-pause-circle' : 'bi-play-circle' }}"></i>
                                </button>
                                <button wire:click="edit({{ $agency->id }})" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button
                                    onclick="confirm('{{ addslashes(__('agencies.confirm_delete')) }}') || event.stopImmediatePropagation()"
                                    wire:click="delete({{ $agency->id }})" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-building fs-1 d-block mb-2 opacity-25"></i>
                                {{ __('agencies.no_schools') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($agencies->hasPages())
            <div class="card-footer py-2">{{ $agencies->links() }}</div>
        @endif
    </div>

    {{-- Modal Création / Édition --}}
    @if($showingModal)
        <div class="modal fade show" style="display:block;background:rgba(0,0,0,.5);" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-building me-2 text-primary"></i>
                            {{ $isEditing ? __('agencies.edit') : __('agencies.add') }}
                        </h5>
                        <button type="button" wire:click="$set('showingModal', false)" class="btn-close"></button>
                    </div>
                    <form wire:submit="save">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">{{ __('agencies.school_name') }}</label>
                                <input wire:model="name" type="text"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="{{ __('agencies.school_name_placeholder') }}">
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">{{ __('users.phone') }}</label>
                                    <input wire:model="phone" type="text"
                                        class="form-control @error('phone') is-invalid @enderror" placeholder="+243...">
                                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">{{ __('users.email') }}</label>
                                    <input wire:model="email" type="email"
                                        class="form-control @error('email') is-invalid @enderror">
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">{{ __('agencies.address') }}</label>
                                <textarea wire:model="address" class="form-control @error('address') is-invalid @enderror"
                                    rows="2"></textarea>
                                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">{{ __('agencies.sub_status') }}</label>
                                    <select wire:model="subscription_status"
                                        class="form-select @error('subscription_status') is-invalid @enderror">
                                        <option value="active">{{ __('agencies.status.active') }}</option>
                                        <option value="inactive">{{ __('agencies.status.inactive') }}</option>
                                        <option value="trial">{{ __('agencies.status.trial') }}</option>
                                        <option value="expired">{{ __('agencies.status.expired') }}</option>
                                    </select>
                                    @error('subscription_status') <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">{{ __('agencies.sub_ends_at') }}</label>
                                    <input wire:model="subscription_ends_at" type="date"
                                        class="form-control @error('subscription_ends_at') is-invalid @enderror">
                                    @error('subscription_ends_at') <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            @if($isEditing && $agencyId)
                                <div class="alert alert-info py-2 small">
                                    <i class="bi bi-info-circle me-1"></i> ID : <strong>AGENCY-{{ $agencyId }}</strong>
                                </div>
                            @endif
                        </div>
                        <div class="modal-footer bg-light rounded-bottom">
                            <button type="button" wire:click="$set('showingModal', false)"
                                class="btn btn-outline-secondary">
                                {{ __('app.cancel') }}
                            </button>
                            <button type="submit" class="btn btn-primary px-4">
                                <span wire:loading wire:target="save" class="spinner-border spinner-border-sm me-2"
                                    role="status"></span>
                                {{ $isEditing ? __('app.save_changes') : __('agencies.add') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
