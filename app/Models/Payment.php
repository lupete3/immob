<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'sale_id',
        'user_id',
        'amount',
        'payment_date',
        'payment_method',
        'reference_number',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'datetime',
    ];

    protected static function booted()
    {
        // Recalculer automatiquement les paiements de la vente à chaque opération sur les paiements
        static::saved(function (Payment $payment) {
            $payment->sale?->recalculatePayments();
        });

        static::created(function (Payment $payment) {
            $plotRef = $payment->sale?->plot?->reference ?? '';
            $clientName = $payment->sale?->client?->name ?? '';
            $desc = $payment->notes === 'Acompte initial de vente.'
                ? "Encaissement acompte vente parcelle référence {$plotRef}"
                : "Encaissement tranche de paiement pour parcelle référence {$plotRef}" . ($clientName ? " (Client: {$clientName})" : "");

            FinancialTransaction::create([
                'agency_id' => $payment->agency_id,
                'user_id' => $payment->user_id,
                'type' => FinancialTransaction::TYPE_CREDIT,
                'category' => 'vente_parcelle',
                'source' => $payment->payment_method === 'banque' ? FinancialTransaction::SOURCE_BANQUE : FinancialTransaction::SOURCE_CAISSE,
                'amount' => $payment->amount,
                'description' => $desc,
                'sale_id' => $payment->sale_id,
                'payment_id' => $payment->id,
                'transaction_date' => $payment->payment_date ?: now(),
            ]);
        });

        static::deleted(function (Payment $payment) {
            $payment->sale?->recalculatePayments();
            $payment->financialTransactions()->delete();
        });
    }

    // ── Relations ─────────────────────────────────────────────────────────────

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function financialTransactions(): HasMany
    {
        return $this->hasMany(FinancialTransaction::class);
    }
}
