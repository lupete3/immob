<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Fiche client - {{ $client->name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; margin: 0; font-size: 8px; line-height: 1.25; }
        .container { padding: 16px; }
        .header { border-bottom: 2px solid #0f766e; padding-bottom: 8px; margin-bottom: 10px; }
        .agency { font-size: 15px; font-weight: 900; color: #0f766e; }
        .meta { color: #64748b; text-align: right; font-size: 7px; }
        .title { font-size: 13px; font-weight: 900; text-transform: uppercase; margin: 8px 0; }
        .panel { border: 1px solid #dbe3ea; background: #f8fafc; padding: 8px; margin-bottom: 8px; }
        .grid { width: 100%; border-collapse: collapse; }
        .grid td { width: 50%; vertical-align: top; padding: 2px 6px 2px 0; }
        .label { color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 7px; }
        .value { font-weight: 800; }
        .summary { width: 100%; border-collapse: collapse; margin: 8px 0 10px; }
        .summary td { width: 33.33%; padding: 6px; border: 1px solid #dbe3ea; background: #fff; }
        .big { display: block; font-size: 11px; font-weight: 900; margin-top: 2px; word-break: break-word; }
        .debt { color: #b91c1c; }
        .paid { color: #047857; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 6px; }
        table.data th { background: #ecfdf5; color: #064e3b; text-transform: uppercase; font-size: 7px; padding: 4px; border: 1px solid #cbd5e1; text-align: left; }
        table.data td { padding: 4px; border: 1px solid #e2e8f0; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #f8fafc; }
        .right { text-align: right; }
        .section { font-size: 10px; font-weight: 900; margin: 10px 0 4px; color: #0f172a; }
        .footer { margin-top: 12px; padding-top: 6px; border-top: 1px solid #e5e7eb; color: #94a3b8; text-align: center; font-size: 7px; }
    </style>
</head>
<body>
<div class="container">
    <table class="header" style="width:100%;">
        <tr>
            <td>
                <div class="agency">{{ $agency->name }}</div>
                <div>{{ $agency->address ?: 'Adresse non renseignée' }}</div>
                <div>{{ $agency->phone ?: 'Téléphone non renseigné' }} - {{ $agency->email ?: 'Email non renseigné' }}</div>
                <div>N° Agrément : {{ $agency->registration_number ?: 'N/A' }}</div>
            </td>
            <td class="meta">
                <strong>Fiche client débiteur</strong><br>
                Généré le {{ $date }}<br>
                Devise : {{ $currency }}
            </td>
        </tr>
    </table>

    <div class="title">Fiche client - {{ $client->name }}</div>

    <div class="panel">
        <table class="grid">
            <tr>
                <td><span class="label">Téléphone</span><br><span class="value">{{ $client->phone ?: 'N/A' }}</span></td>
                <td><span class="label">Email</span><br><span class="value">{{ $client->email ?: 'N/A' }}</span></td>
            </tr>
            <tr>
                <td colspan="2"><span class="label">Adresse</span><br><span class="value">{{ $client->address ?: 'N/A' }}</span></td>
            </tr>
        </table>
    </div>

    <table class="summary">
        <tr>
            <td><span class="label">Valeur contrats</span><span class="big">{{ number_format($totalSalePrice, 2) }}</span></td>
            <td><span class="label">Déjà payé</span><span class="big paid">{{ number_format($totalPaid, 2) }}</span></td>
            <td><span class="label">Solde dû</span><span class="big debt">{{ number_format($totalBalance, 2) }} {{ $currency }}</span></td>
        </tr>
    </table>

    <div class="section">Contrats et soldes</div>
    <table class="data">
        <thead>
            <tr>
                <th>Parcelle</th>
                <th>Date vente</th>
                <th class="right">Contrat</th>
                <th class="right">Payé</th>
                <th class="right">Solde</th>
                <th>Prochaine échéance</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $sale)
                @php
                    $nextInstalment = $sale->instalments->where('status', '!=', 'paye')->sortBy('due_date')->first();
                @endphp
                <tr>
                    <td><strong>{{ $sale->plot->reference }}</strong><br>{{ $sale->plot->location }}</td>
                    <td>{{ $sale->sold_at?->format('d/m/Y') ?: 'N/A' }}</td>
                    <td class="right">{{ number_format($sale->sale_price, 2) }}</td>
                    <td class="right paid">{{ number_format($sale->amount_paid, 2) }}</td>
                    <td class="right debt">{{ number_format($sale->balance, 2) }}</td>
                    <td>{{ $nextInstalment ? $nextInstalment->due_date->format('d/m/Y') . ' - ' . number_format($nextInstalment->due_amount, 2) : 'Aucune' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section">Historique des paiements</div>
    <table class="data">
        <thead>
            <tr>
                <th>Date</th>
                <th>Parcelle</th>
                <th>Méthode</th>
                <th>Référence</th>
                <th class="right">Montant</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales->flatMap->payments->sortByDesc('payment_date') as $payment)
                <tr>
                    <td>{{ $payment->payment_date->format('d/m/Y') }}</td>
                    <td>{{ $payment->sale?->plot?->reference }}</td>
                    <td>{{ str_replace('_', ' ', $payment->payment_method) }}</td>
                    <td>{{ $payment->reference_number ?: 'N/A' }}</td>
                    <td class="right paid">{{ number_format($payment->amount, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;color:#64748b;">Aucun paiement enregistré.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Cette fiche est optimisée pour impression et suivi interne du recouvrement.
    </div>
</div>
</body>
</html>
