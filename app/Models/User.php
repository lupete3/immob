<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'agency_id',
        'role_id',
        'phone',
        'is_active',
        'locale',
    ];

    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // ── Relations ─────────────────────────────────────────────────────────────

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function hasRole(string $slug): bool
    {
        return $this->role?->slug === $slug;
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole(Role::SUPERADMIN);
    }

    public function isProprietaire(): bool
    {
        // 'directeur' est le slug du Propriétaire/Admin
        return $this->hasRole(Role::DIRECTEUR);
    }

    public function isDirecteur(): bool
    {
        return $this->hasRole(Role::DIRECTEUR);
    }

    public function isAssistant(): bool
    {
        // 'secretaire' ou 'enseignant' ou 'comptable' peuvent être associés
        return in_array($this->role?->slug, [Role::SECRETAIRE, Role::ENSEIGNANT]);
    }

    public function isComptable(): bool
    {
        return $this->hasRole(Role::COMPTABLE);
    }

    public function canManageUsers(): bool
    {
        return $this->isProprietaire() || $this->isSuperAdmin();
    }

    public function canManageFinances(): bool
    {
        return $this->isProprietaire() || $this->isComptable();
    }

    public function agencyId(): ?int
    {
        return $this->agency_id;
    }
}
