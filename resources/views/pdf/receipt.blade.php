<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reçu de Paiement - {{ $plot->reference }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
            font-size: 9px;
            line-height: 1.25;
        }
        .container {
            padding: 16px;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #10b981;
            padding-bottom: 8px;
            margin-bottom: 14px;
        }
        .logo-text {
            font-size: 16px;
            font-weight: bold;
            color: #10b981;
        }
        .agency-details {
            text-align: right;
            font-size: 8px;
            color: #666;
        }
        .receipt-title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 12px;
            color: #111827;
        }
        .info-grid {
            width: 100%;
            margin-bottom: 12px;
        }
        .info-col {
            width: 50%;
            vertical-align: top;
        }
        .info-card {
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            padding: 8px;
            border-radius: 8px;
            margin-right: 10px;
        }
        .info-card-left {
            margin-right: 10px;
        }
        .info-card-right {
            margin-left: 10px;
        }
        .card-title {
            font-weight: bold;
            font-size: 8px;
            text-transform: uppercase;
            color: #9ca3af;
            margin-bottom: 4px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 2px;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .details-table th {
            background-color: #f3f4f6;
            color: #374151;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8px;
            padding: 5px;
            border: 1px solid #e5e7eb;
        }
        .details-table td {
            padding: 6px 5px;
            border: 1px solid #e5e7eb;
        }
        .financial-summary {
            width: 100%;
            margin-top: 8px;
            border-collapse: collapse;
        }
        .financial-summary td {
            padding: 4px 5px;
        }
        .financial-summary .label {
            text-align: right;
            width: 70%;
            font-weight: bold;
            color: #4b5563;
        }
        .financial-summary .value {
            text-align: right;
            width: 30%;
            font-weight: bold;
        }
        .highlight-row {
            background-color: #ecfdf5;
            color: #065f46;
            font-size: 10px;
        }
        .highlight-danger {
            background-color: #fef2f2;
            color: #991b1b;
        }
        .signatures-table {
            width: 100%;
            margin-top: 24px;
        }
        .signature-col {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }
        .signature-line {
            width: 200px;
            border-bottom: 1px solid #9ca3af;
            margin: 0 auto 10px auto;
            padding-top: 24px;
        }
        .footer-note {
            text-align: center;
            font-size: 8px;
            color: #9ca3af;
            margin-top: 24px;
            border-top: 1px solid #e5e7eb;
            padding-top: 6px;
        }
    </style>
</head>
<body>

    <div class="container">
        
        <!-- Header -->
        <table class="header-table">
            <tr>
                <td>
                    <span class="logo-text">{{ $agency->name }}</span><br>
                    <span style="font-size: 8px; color:#666;">Agence Immobilière & Promotion Foncière</span>
                </td>
                <td class="agency-details">
                    Adresse : {{ $agency->address ?: 'RDC' }}<br>
                    Téléphone : {{ $agency->phone ?: 'N/A' }}<br>
                    Email : {{ $agency->email ?: 'N/A' }}<br>
                    N° Agrément : {{ $agency->registration_number ?: 'N/A' }}
                </td>
            </tr>
        </table>

        <!-- Receipt Title -->
        <div class="receipt-title">
            Reçu de Paiement N° {{ str_pad($payment->id, 5, '0', STR_PAD_LEFT) }}
        </div>

        <!-- Info Grid -->
        <table class="info-grid">
            <tr>
                <!-- Client Details -->
                <td class="info-col">
                    <div class="info-card info-card-left">
                        <div class="card-title">Aquéreur (Client)</div>
                        <strong>{{ $client->name }}</strong><br>
                        Téléphone : {{ $client->phone }}<br>
                        Email : {{ $client->email ?: 'N/A' }}<br>
                        Adresse : {{ $client->address ?: 'N/A' }}
                    </div>
                </td>
                <!-- Plot Details -->
                <td class="info-col">
                    <div class="info-card info-card-right">
                        <div class="card-title">Détails de la parcelle</div>
                        <strong>Référence : {{ $plot->reference }}</strong><br>
                        Localisation : {{ $plot->location }}<br>
                        Superficie : {{ number_format($plot->surface, 0) }} m²<br>
                        Type : Parcelle résidentielle / commerciale
                    </div>
                </td>
            </tr>
        </table>

        <!-- Transaction Details Table -->
        <table class="details-table">
            <thead>
                <tr>
                    <th style="width: 15%">Réf. Vente</th>
                    <th style="width: 50%">Désignation</th>
                    <th style="width: 15%">Date Versement</th>
                    <th style="width: 20%">Méthode</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="text-align: center; font-weight: bold; color: #10b981;">VENTE-{{ str_pad($sale->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>Versement pour l'acquisition de la parcelle de terre cadastrée <strong>{{ $plot->reference }}</strong> d'une superficie de {{ number_format($plot->surface, 0) }} m² située à {{ $plot->location }}.</td>
                    <td style="text-align: center;">{{ $payment->payment_date->format('d/m/Y') }}</td>
                    <td style="text-align: center; text-transform: uppercase; font-size: 8px;">{{ str_replace('_', ' ', $payment->payment_method) }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Financial Summary -->
        <table class="financial-summary">
            <tr>
                <td class="label">Prix total convenu (A) :</td>
                <td class="value">{{ number_format($sale->sale_price, 2) }} {{ $currency }}</td>
            </tr>
            <tr>
                <td class="label">Total versé antérieurement (B) :</td>
                <td class="value">{{ number_format($sale->amount_paid - $payment->amount, 2) }} {{ $currency }}</td>
            </tr>
            <tr class="highlight-row">
                <td class="label" style="border-top: 1px solid #10b981; border-bottom: 1px solid #10b981;">Montant encaissé sur ce versement (C) :</td>
                <td class="value" style="border-top: 1px solid #10b981; border-bottom: 1px solid #10b981; font-size: 10px;">{{ number_format($payment->amount, 2) }} {{ $currency }}</td>
            </tr>
            <tr class="highlight-danger">
                <td class="label" style="border-bottom: 1px solid #ef4444;">Solde restant dû (A - B - C) :</td>
                <td class="value" style="border-bottom: 1px solid #ef4444; color: #b91c1c;">{{ number_format($sale->balance, 2) }} {{ $currency }}</td>
            </tr>
        </table>

        <!-- Reference notes -->
        @if($payment->reference_number)
            <div style="margin-top: 10px; font-size: 8px; font-style: italic; color:#555;">
                * Référence bancaire / mobile money de la transaction : <strong>{{ $payment->reference_number }}</strong>
            </div>
        @endif

        <!-- Signatures -->
        <table class="signatures-table">
            <tr>
                <td class="signature-col">
                    <strong>Pour l'Agence (Caisse/Comptabilité)</strong>
                    <div class="signature-line"></div>
                    <span style="font-size: 8px; color: #666;">{{ $payment->user?->name ?: 'Le Comptable' }}</span>
                </td>
                <td class="signature-col">
                    <strong>L'Aquéreur (Client)</strong>
                    <div class="signature-line"></div>
                    <span style="font-size: 8px; color: #666;">{{ $client->name }}</span>
                </td>
            </tr>
        </table>

        <!-- Footer -->
        <div class="footer-note">
            Ce reçu certifie le versement de la somme indiquée ci-dessus sous réserve de l'encaissement effectif des fonds.<br>
            Fait à {{ $agency->address ? explode(',', $agency->address)[0] : 'Goma' }}, le {{ $payment->payment_date->format('d/m/Y') }}
        </div>

    </div>

</body>
</html>
