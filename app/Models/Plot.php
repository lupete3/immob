<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Plot extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'reference',
        'location',
        'latitude',
        'longitude',
        'surface',
        'price',
        'status',
        'images',
        'description',
    ];

    protected $casts = [
        'surface' => 'decimal:2',
        'price' => 'decimal:2',
    ];

    // Constantes de statut
    const STATUS_DISPONIBLE = 'disponible';
    const STATUS_RESERVEE = 'reservee';
    const STATUS_VENDUE = 'vendue';

    public function getImagesAttribute($value): array
    {
        return $this->normalizeImages($value);
    }

    public function setImagesAttribute($value): void
    {
        $this->attributes['images'] = json_encode($this->normalizeImages($value));
    }

    private function normalizeImages($value): array
    {
        if ($value === null || $value === '') {
            return [];
        }

        if (is_array($value)) {
            return array_values(array_filter($value, fn ($image) => is_string($image) && $image !== ''));
        }

        if (is_string($value)) {
            $decoded = json_decode($value, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                return $this->normalizeImages($decoded);
            }

            return [$value];
        }

        return [];
    }

    // ── Relations ─────────────────────────────────────────────────────────────

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function activeSale(): HasOne
    {
        return $this->hasOne(Sale::class)->where('status', '!=', 'annulee')->latestOfMany();
    }

    // ── Scopes ────────────────────────────────────────────────────────────────

    public function scopeDisponible($query)
    {
        return $query->where('status', self::STATUS_DISPONIBLE);
    }

    public function scopeReservee($query)
    {
        return $query->where('status', self::STATUS_RESERVEE);
    }

    public function scopeVendue($query)
    {
        return $query->where('status', self::STATUS_VENDUE);
    }
}
