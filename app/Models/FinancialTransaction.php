<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'user_id',
        'type',
        'category',
        'source',
        'amount',
        'description',
        'transaction_date',
        'sale_id',
        'payment_id',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'datetime',
    ];

    const TYPE_CREDIT = 'credit'; // Entrée d'argent
    const TYPE_DEBIT = 'debit';   // Sortie d'argent

    const SOURCE_CAISSE = 'caisse';
    const SOURCE_BANQUE = 'banque';

    // ── Relations ─────────────────────────────────────────────────────────────

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    // ── Scopes ────────────────────────────────────────────────────────────────

    public function scopeCredit($query)
    {
        return $query->where('type', self::TYPE_CREDIT);
    }

    public function scopeDebit($query)
    {
        return $query->where('type', self::TYPE_DEBIT);
    }

    public function scopeCaisse($query)
    {
        return $query->where('source', self::SOURCE_CAISSE);
    }

    public function scopeBanque($query)
    {
        return $query->where('source', self::SOURCE_BANQUE);
    }
}
