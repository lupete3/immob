<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rapport Financier - {{ $month }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1f2937;
            margin: 0;
            padding: 0;
            font-size: 9px;
            line-height: 1.25;
        }
        .container { padding: 16px; }
        .header-band {
            background: linear-gradient(135deg, #059669, #0f766e);
            color: white;
            padding: 12px 16px;
            margin: -16px -16px 16px -16px;
        }
        .header-band h1 { margin: 0; font-size: 16px; font-weight: bold; }
        .header-band p  { margin: 3px 0 0; font-size: 8px; opacity: 0.85; }
        .header-table { width: 100%; }
        .agency-meta { text-align: right; font-size: 7px; line-height: 1.35; opacity: 0.9; }
        
        /* KPI Summary Grid */
        .kpi-table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        .kpi-table td { width: 25%; vertical-align: top; padding: 0 3px; }
        .kpi-card {
            border-radius: 8px;
            padding: 8px;
            text-align: center;
        }
        .kpi-card .label { font-size: 7px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.3px; margin-bottom: 3px; }
        .kpi-card .value { font-size: 11px; font-weight: 900; line-height: 1.1; word-break: break-word; }
        .kpi-card .sub   { font-size: 7px; margin-top: 2px; opacity: 0.75; }
        .kpi-green   { background: #ecfdf5; color: #065f46; border: 1px solid #6ee7b7; }
        .kpi-red     { background: #fef2f2; color: #991b1b; border: 1px solid #fca5a5; }
        .kpi-amber   { background: #fffbeb; color: #92400e; border: 1px solid #fcd34d; }
        .kpi-slate   { background: #f8fafc; color: #334155; border: 1px solid #cbd5e1; }
        
        /* Sections */
        .section-title {
            font-size: 10px;
            font-weight: bold;
            color: #111827;
            border-left: 4px solid #10b981;
            padding-left: 6px;
            margin: 12px 0 6px;
        }
        
        /* Transactions Table */
        .tx-table { width: 100%; border-collapse: collapse; font-size: 8px; }
        .tx-table th {
            background: #f1f5f9;
            color: #374151;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 7px;
            padding: 4px 5px;
            border: 1px solid #e2e8f0;
            text-align: left;
        }
        .tx-table td { padding: 4px 5px; border: 1px solid #f1f5f9; }
        .tx-table tr:nth-child(even) td { background: #f9fafb; }
        .credit { color: #059669; font-weight: bold; }
        .debit  { color: #dc2626; font-weight: bold; }
        
        /* Net result box */
        .result-box {
            border-radius: 10px;
            padding: 9px 12px;
            margin: 10px 0;
            display: flex;
        }
        .result-positive { background: #ecfdf5; border: 1px solid #6ee7b7; color: #065f46; }
        .result-negative { background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; }
        
        .footer-note {
            text-align: center;
            font-size: 7px;
            color: #9ca3af;
            margin-top: 16px;
            padding-top: 6px;
            border-top: 1px solid #e5e7eb;
        }
    </style>
</head>
<body>
<div class="container">

    <!-- Header Band -->
    <div class="header-band">
        <table class="header-table">
            <tr>
                <td>
                    <h1>{{ $agency->name }}</h1>
                    <p>RAPPORT FINANCIER - {{ strtoupper($month) }} - Généré le {{ $date }}</p>
                </td>
                <td class="agency-meta">
                    {{ $agency->address ?: 'Adresse non renseignée' }}<br>
                    {{ $agency->phone ?: 'Téléphone non renseigné' }} - {{ $agency->email ?: 'Email non renseigné' }}<br>
                    N° Agrément : {{ $agency->registration_number ?: 'N/A' }}<br>
                    Devise : {{ $currency }}
                </td>
            </tr>
        </table>
    </div>

    <!-- KPI Cards -->
    <table class="kpi-table">
        <tr>
            <td>
                <div class="kpi-card kpi-green">
                    <div class="label">Total Recettes</div>
                    <div class="value">{{ number_format($totalIncomes, 0) }}</div>
                    <div class="sub">{{ $currency }} - Crédits de la période</div>
                </div>
            </td>
            <td>
                <div class="kpi-card kpi-red">
                    <div class="label">Total Charges</div>
                    <div class="value">{{ number_format($totalExpenses, 0) }}</div>
                    <div class="sub">{{ $currency }} - Débits de la période</div>
                </div>
            </td>
            <td>
                <div class="kpi-card kpi-amber">
                    <div class="label">Créances Actives</div>
                    <div class="value">{{ number_format($totalReceivables, 0) }}</div>
                    <div class="sub">{{ $currency }} - Soldes à recouvrir</div>
                </div>
            </td>
            <td>
                <div class="kpi-card kpi-slate">
                    <div class="label">Valeur Stock Foncier</div>
                    <div class="value">{{ number_format($totalStockValue, 0) }}</div>
                    <div class="sub">{{ $currency }} - {{ $availablePlotsCount }} parcelle(s) disponible(s)</div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Net Profit Result -->
    @php $profit = $netProfit; @endphp
    <div class="result-box {{ $profit >= 0 ? 'result-positive' : 'result-negative' }}">
        <div style="flex: 1;">
            <div style="font-size: 8px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.3px; opacity: 0.75;">
                Résultat Net d'Exploitation de la Période
            </div>
            <div style="font-size: 16px; font-weight: 900; margin-top: 2px;">
                {{ $profit >= 0 ? '+' : '' }}{{ number_format($profit, 2) }} {{ $currency }}
            </div>
        </div>
        <div style="font-size: 8px; opacity: 0.65; text-align: right; align-self: center;">
            Recettes ({{ number_format($totalIncomes, 2) }}) - Charges ({{ number_format($totalExpenses, 2) }})
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="section-title">Journal Détaillé des Opérations de la Période</div>
    
    @if($transactions->isEmpty())
        <p style="color: #9ca3af; font-style: italic;">Aucune transaction enregistrée pour cette période.</p>
    @else
        <table class="tx-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Catégorie</th>
                    <th>Compte</th>
                    <th>Libellé</th>
                    <th style="text-align: right;">Montant ({{ $currency }})</th>
                    <th style="text-align: center;">Type</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $tx)
                    <tr>
                        <td>{{ $tx->transaction_date->format('d/m/Y') }}</td>
                        <td style="font-size: 8px; color: #4b5563; text-transform: capitalize;">
                            {{ str_replace('_', ' ', $tx->category) }}
                        </td>
                        <td style="text-transform: uppercase; font-size: 8px;">{{ $tx->source }}</td>
                        <td>{{ $tx->description }}</td>
                        <td style="text-align: right;" class="{{ $tx->type === 'credit' ? 'credit' : 'debit' }}">
                            {{ $tx->type === 'credit' ? '+' : '-' }}{{ number_format($tx->amount, 2) }}
                        </td>
                        <td style="text-align: center;">
                            <span style="
                                font-size: 7px;
                                font-weight: bold;
                                text-transform: uppercase;
                                padding: 1px 4px;
                                border-radius: 4px;
                                background: {{ $tx->type === 'credit' ? '#d1fae5' : '#fee2e2' }};
                                color: {{ $tx->type === 'credit' ? '#065f46' : '#991b1b' }};
                            ">
                                {{ $tx->type === 'credit' ? 'RECETTE' : 'CHARGE' }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totaux finaux -->
        <table style="width: 100%; margin-top: 6px; font-size: 8px;">
            <tr>
                <td style="text-align: right; width: 75%; padding: 3px 5px; font-weight: bold; color: #374151;">
                    Total Recettes :
                </td>
                <td style="text-align: right; padding: 3px 5px; font-weight: 900; color: #059669;">
                    +{{ number_format($totalIncomes, 2) }} {{ $currency }}
                </td>
            </tr>
            <tr>
                <td style="text-align: right; width: 75%; padding: 3px 5px; font-weight: bold; color: #374151;">
                    Total Charges :
                </td>
                <td style="text-align: right; padding: 3px 5px; font-weight: 900; color: #dc2626;">
                    -{{ number_format($totalExpenses, 2) }} {{ $currency }}
                </td>
            </tr>
            <tr style="background: {{ $profit >= 0 ? '#ecfdf5' : '#fef2f2' }};">
                <td style="text-align: right; width: 75%; padding: 4px 5px; font-weight: bold; border-top: 2px solid #374151; color: #111827;">
                    RÉSULTAT NET :
                </td>
                <td style="text-align: right; padding: 4px 5px; font-weight: 900; font-size: 10px; border-top: 2px solid #374151; color: {{ $profit >= 0 ? '#059669' : '#dc2626' }};">
                    {{ $profit >= 0 ? '+' : '' }}{{ number_format($profit, 2) }} {{ $currency }}
                </td>
            </tr>
        </table>
    @endif

    <!-- Footer -->
    <div class="footer-note">
        Ce rapport est généré automatiquement par le système de gestion immobilière de {{ $agency->name }}.<br>
        Les montants sont exprimés en {{ $currency }}. Document confidentiel - Usage interne uniquement.
    </div>

</div>
</body>
</html>
