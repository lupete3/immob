<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = ['name', 'slug', 'permissions'];

    protected $casts = [
        'permissions' => 'array',
    ];

    // ── Slugs constants ──────────────────────────────────────────────────────
    const SUPERADMIN = 'superadmin';
    const DIRECTEUR = 'directeur';
    const ENSEIGNANT = 'enseignant';
    const COMPTABLE = 'comptable';
    const SECRETAIRE = 'secretaire';

    const PERMISSIONS_SUPERADMIN = ['dashboard', 'schools', 'settings'];
    const PERMISSIONS_DIRECTEUR = ['dashboard', 'users', 'settings', 'reports', 'finances'];
    const PERMISSIONS_COMPTABLE = ['dashboard', 'finances'];
    const PERMISSIONS_DEFAULT = ['dashboard'];

    public static function getPermissionsFor(string $slug): array
    {
        return match ($slug) {
            self::SUPERADMIN => self::PERMISSIONS_SUPERADMIN,
            self::DIRECTEUR => self::PERMISSIONS_DIRECTEUR,
            self::COMPTABLE => self::PERMISSIONS_COMPTABLE,
            default => self::PERMISSIONS_DEFAULT,
        };
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions ?? []);
    }

    public function displayName(): string
    {
        return __("users.roles.{$this->slug}");
    }
}
