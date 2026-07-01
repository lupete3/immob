<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Instalment extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'due_amount',
        'due_date',
        'status',
    ];

    protected $casts = [
        'due_amount' => 'decimal:2',
        'due_date' => 'date',
    ];

    const STATUS_EN_ATTENTE = 'en_attente';
    const STATUS_PAYE = 'paye';
    const STATUS_EN_RETARD = 'en_retard';

    // ── Relations ─────────────────────────────────────────────────────────────

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    // ── Scopes ────────────────────────────────────────────────────────────────

    public function scopeEnAttente($query)
    {
        return $query->where('status', self::STATUS_EN_ATTENTE);
    }

    public function scopePaye($query)
    {
        return $query->where('status', self::STATUS_PAYE);
    }

    public function scopeEnRetard($query)
    {
        return $query->where('status', self::STATUS_EN_RETARD);
    }
}
