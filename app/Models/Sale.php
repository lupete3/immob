<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'plot_id',
        'client_id',
        'user_id',
        'sale_price',
        'amount_paid',
        'balance',
        'status',
        'sold_at',
    ];

    protected $casts = [
        'sale_price' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'balance' => 'decimal:2',
        'sold_at' => 'datetime',
    ];

    // Constantes de statut de vente
    const STATUS_PARTIELLE = 'partielle';
    const STATUS_COMPLETE = 'complete';
    const STATUS_ANNULEE = 'annulee';

    // ── Relations ─────────────────────────────────────────────────────────────

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function plot(): BelongsTo
    {
        return $this->belongsTo(Plot::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function instalments(): HasMany
    {
        return $this->hasMany(Instalment::class);
    }

    public function financialTransactions(): HasMany
    {
        return $this->hasMany(FinancialTransaction::class);
    }

    // ── Helpers & Business Logic ──────────────────────────────────────────────

    /**
     * Recalcule et met à jour le montant payé et le solde de la vente.
     * Passe automatiquement le statut à 'complete' si le solde est nul.
     */
    public function recalculatePayments(): void
    {
        $totalPaid = $this->payments()->sum('amount');
        
        $this->amount_paid = $totalPaid;
        $this->balance = max(0.00, $this->sale_price - $totalPaid);
        
        if ($this->balance <= 0) {
            $this->status = self::STATUS_COMPLETE;
        } else {
            $this->status = self::STATUS_PARTIELLE;
        }

        $this->save();
    }
}
