<!DOCTYPE html>
<html dir="{{ $isRtl ? 'rtl' : 'ltr' }}" lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: 'dejavusans', sans-serif;
            color: #1A2B4B;
            font-size: 13px;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #1A2B4B;
            color: #FFFFFF;
            padding: 30px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .firm-name {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .firm-info {
            font-size: 11px;
            opacity: 0.8;
        }
        .invoice-label {
            font-size: 28px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .invoice-meta {
            font-size: 14px;
            color: #93C5FD;
            margin-top: 5px;
        }

        .info-section {
            margin: 20px 0;
        }
        .info-box {
            background-color: #F8FAFC;
            border: 1px solid #E2E8F0;
            padding: 20px;
        }
        .label {
            color: #64748B;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 8px;
            display: block;
        }
        .client-name {
            font-size: 16px;
            font-weight: bold;
            color: #1A2B4B;
            margin-bottom: 5px;
        }
        .client-details {
            font-size: 12px;
            color: #64748B;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
        }
        .items-table th {
            background-color: #1A2B4B;
            color: #FFFFFF;
            padding: 12px 15px;
            text-align: {{ $isRtl ? 'right' : 'left' }};
            font-size: 11px;
            text-transform: uppercase;
        }
        .items-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #E2E8F0;
        }
        .row-even {
            background-color: #F8FAFC;
        }
        .total-row td {
            padding: 20px 15px;
            font-size: 18px;
            font-weight: bold;
            background-color: #F8FAFC;
        }

        .notes-box {
            background-color: #FFF9EB;
            border-{{ $isRtl ? 'right' : 'left' }}: 4px solid #F59E0B;
            padding: 15px;
            margin-top: 20px;
        }
        .notes-label {
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            color: #92400E;
            margin-bottom: 5px;
        }
        .notes-content {
            font-size: 12px;
            color: #92400E;
        }

        .terms-box {
            background-color: #F0FDF4;
            border: 1px solid #BBF7D0;
            padding: 15px;
            margin-top: 15px;
            font-size: 12px;
        }

        .signature-section {
            margin-top: 60px;
            width: 100%;
        }
        .signature-box {
            border-top: 2px solid #1A2B4B;
            padding-top: 10px;
            text-align: center;
            color: #64748B;
            font-size: 11px;
        }

        .footer {
            margin-top: 50px;
            border-top: 1px solid #E2E8F0;
            padding-top: 15px;
            text-align: center;
            font-size: 10px;
            color: #94A3B8;
        }

        /* Payments Table Styles */
        .payments-summary {
            margin-top: 15px;
            width: 100%;
            border-collapse: collapse;
        }
        .payments-summary td {
            padding: 8px 15px;
            border-bottom: 1px solid #F1F5F9;
        }
        .text-emerald { color: #059669; }
        .text-red { color: #DC2626; }
        .font-bold { font-weight: bold; }
        .bg-slate { background-color: #F8FAFC; }
    </style>
</head>
<body>
    <!-- 1. HEADER -->
    <div class="header">
        <table class="header-table">
            <tr>
                <td style="width: 50%; vertical-align: top;">
                    <div class="firm-name">{{ $invoice->tenant->name }}</div>
                    <div class="firm-info">
                        {{ $invoice->tenant->address ?? 'Casablanca, Morocco' }}
                    </div>
                </td>
                <td style="width: 50%; text-align: {{ $isRtl ? 'left' : 'right' }}; vertical-align: top;">
                    <div class="invoice-label">
                        {{ __('invoices.show.invoice_title') }}
                    </div>
                    <div class="invoice-meta">
                        {{ $invoice->number }}
                    </div>
                    <div style="font-size: 11px; margin-top: 10px;">
                        {{ __('invoices.show.issued') }}: {{ $invoice->issue_date->format('d M Y') }}<br>
                        {{ __('invoices.show.due') }}: {{ $invoice->due_date->format('d M Y') }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- 2. CLIENT INFO BOX -->
    <div class="info-section">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 60%; vertical-align: top; padding-{{ $isRtl ? 'left' : 'right' }}: 10px;">
                    <div class="info-box">
                        <span class="label">{{ __('invoices.form.client') }}</span>
                        <div class="client-name">{{ $invoice->client->name }}</div>
                        <div class="client-details">
                            {{ $invoice->client->email }}<br>
                            {{ $invoice->client->phone ?? '' }}
                        </div>
                    </div>
                </td>
                <td style="width: 40%; vertical-align: top;">
                    @if($invoice->legalCase)
                        <div class="info-box" style="border-{{ $isRtl ? 'right' : 'left' }}: none;">
                            <span class="label">{{ __('invoices.show.related_case') }}</span>
                            <div style="font-weight: bold; color: #1A2B4B;">{{ $invoice->legalCase->title }}</div>
                            <div style="font-size: 11px; color: #64748B; margin-top: 5px;">
                                {{ ucfirst($invoice->legalCase->status) }}
                            </div>
                        </div>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <!-- 3. LINE ITEMS TABLE -->
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 50%;">{{ __('invoices.form.description') }}</th>
                <th style="width: 10%; text-align: center;">{{ __('invoices.form.qty') }}</th>
                <th style="width: 20%; text-align: {{ $isRtl ? 'left' : 'right' }};">{{ __('invoices.form.unit_price') }}</th>
                <th style="width: 20%; text-align: {{ $isRtl ? 'left' : 'right' }};">{{ __('invoices.form.total') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $index => $item)
                <tr class="{{ $index % 2 === 0 ? '' : 'row-even' }}">
                    <td>{{ $item->description }}</td>
                    <td style="text-align: center;">{{ (float)$item->quantity }}</td>
                    <td style="text-align: {{ $isRtl ? 'left' : 'right' }};">{{ number_format($item->unit_price, 2) }}</td>
                    <td style="text-align: {{ $isRtl ? 'left' : 'right' }}; font-weight: bold;">{{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="3" style="text-align: {{ $isRtl ? 'left' : 'right' }}; color: #64748B; font-size: 14px;">{{ __('invoices.form.grand_total') }}</td>
                <td style="text-align: {{ $isRtl ? 'left' : 'right' }}; color: #1A2B4B;">{{ number_format($invoice->total_amount, 2) }} <span style="font-size: 11px; font-weight: normal;">MAD</span></td>
            </tr>
        </tbody>
    </table>

    <!-- 3.5 PAYMENTS SUMMARY -->
    @if($invoice->payments->count() > 0)
        <div style="margin-top: -10px;">
            <table class="payments-summary">
                @foreach($invoice->payments as $payment)
                    <tr style="font-size: 11px; color: #64748B;">
                        <td style="width: 50%;">
                            {{ __('invoices.payments.date') }}: {{ $payment->payment_date->format('d/m/Y') }} 
                            <span style="margin: 0 5px;">•</span> 
                            {{ __('invoices.payments.methods.' . $payment->payment_method) }}
                        </td>
                        <td style="width: 30%; text-align: {{ $isRtl ? 'left' : 'right' }};">
                            @if($payment->notes) <span style="font-style: italic; font-size: 10px;">"{{ $payment->notes }}"</span> @endif
                        </td>
                        <td style="width: 20%; text-align: {{ $isRtl ? 'left' : 'right' }}; font-weight: bold;" class="text-emerald">
                            - {{ number_format($payment->amount, 2) }}
                        </td>
                    </tr>
                @endforeach
                
                <tr class="bg-slate font-bold">
                    <td colspan="2" style="text-align: {{ $isRtl ? 'left' : 'right' }}; color: #64748B;">{{ __('invoices.payments.total_paid') }}</td>
                    <td style="text-align: {{ $isRtl ? 'left' : 'right' }};" class="text-emerald">{{ number_format($invoice->total_paid, 2) }} MAD</td>
                </tr>
                
                @if($invoice->remaining_amount > 0)
                    <tr class="font-bold" style="background-color: #FFF1F2;">
                        <td colspan="2" style="text-align: {{ $isRtl ? 'left' : 'right' }}; color: #BE123C;">{{ __('invoices.payments.remaining') }}</td>
                        <td style="text-align: {{ $isRtl ? 'left' : 'right' }};" class="text-red">{{ number_format($invoice->remaining_amount, 2) }} MAD</td>
                    </tr>
                @else
                    <tr class="font-bold" style="background-color: #F0FDF4;">
                        <td colspan="2" style="text-align: {{ $isRtl ? 'left' : 'right' }}; color: #166534; text-transform: uppercase;">{{ __('invoices.status.paid') }}</td>
                        <td style="text-align: {{ $isRtl ? 'left' : 'right' }}; color: #166534;">0.00 MAD</td>
                    </tr>
                @endif
            </table>
        </div>
    @endif

    <!-- 4. NOTES SECTION -->
    @if($invoice->notes)
        <div class="notes-box">
            <div class="notes-label">{{ __('invoices.form.notes') }}</div>
            <div class="notes-content">{{ $invoice->notes }}</div>
        </div>
    @endif

    <!-- 5. PAYMENT TERMS -->
    <div class="terms-box">
        <strong>{{ __('invoices.show.due') }}:</strong> {{ $invoice->due_date->format('d M Y') }}
        <span style="margin-{{ $isRtl ? 'right' : 'left' }}: 20px;">
            <strong>{{ __('invoices.filter.status') }}:</strong>
            <span style="color: {{ 
                match($invoice->status->value) {
                    'paid' => '#10B981',
                    'partially_paid' => '#0891B2',
                    'overdue' => '#EF4444',
                    'sent' => '#3B82F6',
                    default => '#64748B'
                }
            }}; font-weight: bold; text-transform: uppercase;">
                {{ $invoice->status->label() }}
            </span>
        </span>
    </div>

    <!-- 6. STAMP / SIGNATURE ZONE -->
    <table class="signature-section" style="border-collapse: separate; border-spacing: 40px 0;">
        <tr>
            <td style="width: 50%;">
                <div style="height: 60px;"></div>
                <div class="signature-box">
                    {{ __('invoices.show.authorized_signature') }}
                </div>
            </td>
            <td style="width: 50%;">
                <div style="height: 60px;"></div>
                <div class="signature-box">
                    {{ __('invoices.show.client_acknowledgment') }}
                </div>
            </td>
        </tr>
    </table>

    <!-- 7. FOOTER -->
    <div class="footer">
        Generated by LexMorocco — {{ $invoice->tenant->name }} — {{ now()->format('d M Y H:i') }}
    </div>
</body>
</html>
