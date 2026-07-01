<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Situation des créances</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; margin: 0; font-size: 8px; line-height: 1.25; }
        .container { padding: 16px; }
        .header { border-bottom: 2px solid #0f766e; padding-bottom: 8px; margin-bottom: 10px; }
        .agency { font-size: 15px; font-weight: 900; color: #0f766e; }
        .meta { color: #64748b; text-align: right; font-size: 7px; }
        .title { font-size: 13px; font-weight: 900; text-transform: uppercase; margin: 8px 0; }
        .summary { width: 100%; border-collapse: collapse; margin: 8px 0 10px; }
        .summary td { width: 25%; padding: 6px; border: 1px solid #dbe3ea; background: #f8fafc; }
        .label { display: block; font-size: 7px; color: #64748b; text-transform: uppercase; font-weight: 700; }
        .value { display: block; font-size: 10px; font-weight: 900; margin-top: 2px; word-break: break-word; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #ecfdf5; color: #064e3b; text-transform: uppercase; font-size: 7px; padding: 4px; border: 1px solid #cbd5e1; text-align: left; }
        table.data td { padding: 4px; border: 1px solid #e2e8f0; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #f8fafc; }
        .right { text-align: right; }
        .debt { color: #b91c1c; font-weight: 900; }
        .paid { color: #047857; font-weight: 800; }
        .footer { margin-top: 10px; padding-top: 6px; border-top: 1px solid #e5e7eb; color: #94a3b8; text-align: center; font-size: 7px; }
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
                <strong>Situation des créances</strong><br>
                Généré le {{ $date }}<br>
                Devise : {{ $currency }}
            </td>
        </tr>
    </table>

    <div class="title">Etat global des clients débiteurs</div>

    <table class="summary">
        <tr>
            <td><span class="label">Débiteurs</span><span class="value">{{ number_format($sales->count(), 0) }}</span></td>
            <td><span class="label">Contrats</span><span class="value">{{ number_format($totalSalePrice, 2) }}</span></td>
            <td><span class="label">Payé</span><span class="value paid">{{ number_format($totalPaid, 2) }}</span></td>
            <td><span class="label">Solde dû</span><span class="value debt">{{ number_format($totalBalance, 2) }} {{ $currency }}</span></td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>Client</th>
                <th>Contact</th>
                <th>Parcelle</th>
                <th class="right">Contrat</th>
                <th class="right">Payé</th>
                <th class="right">Solde</th>
                <th>Prochaine échéance</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $sale)
                @php
                    $nextInstalment = $sale->instalments->where('status', '!=', 'paye')->sortBy('due_date')->first();
                @endphp
                <tr>
                    <td><strong>{{ $sale->client->name }}</strong></td>
                    <td>{{ $sale->client->phone ?: 'N/A' }}<br>{{ $sale->client->email ?: '' }}</td>
                    <td><strong>{{ $sale->plot->reference }}</strong><br>{{ $sale->plot->location }}</td>
                    <td class="right">{{ number_format($sale->sale_price, 2) }}</td>
                    <td class="right paid">{{ number_format($sale->amount_paid, 2) }}</td>
                    <td class="right debt">{{ number_format($sale->balance, 2) }}</td>
                    <td>{{ $nextInstalment ? $nextInstalment->due_date->format('d/m/Y') . ' - ' . number_format($nextInstalment->due_amount, 2) : 'Aucune' }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center;color:#64748b;">Aucune créance trouvée.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Document confidentiel - Situation générée automatiquement pour le suivi du recouvrement.
    </div>
</div>
</body>
</html>
