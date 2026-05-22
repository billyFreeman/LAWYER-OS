<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('cases.billing.table.invoice') }} {{ $billing->invoice_number }}</title>
    <style>
        @page { margin: 40px; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.5;
            direction: {{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }};
            text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }};
        }
        .header { width: 100%; border-bottom: 2px solid #1e3a8a; padding-bottom: 20px; margin-bottom: 30px; }
        .logo { width: 120px; max-height: 60px; }
        .firm-info { float: {{ app()->getLocale() == 'ar' ? 'left' : 'right' }}; text-align: {{ app()->getLocale() == 'ar' ? 'left' : 'right' }}; font-size: 11px; color: #666; }
        .firm-name { font-size: 18px; font-weight: bold; color: #1e3a8a; margin-bottom: 5px; }
        
        .invoice-title { font-size: 24px; font-weight: bold; color: #1e3a8a; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 1px; }
        
        .info-grid { width: 100%; margin-bottom: 30px; }
        .info-col { width: 48%; display: inline-block; vertical-align: top; }
        .info-label { font-size: 10px; font-weight: bold; color: #999; text-transform: uppercase; margin-bottom: 3px; }
        .info-value { font-size: 13px; font-weight: bold; color: #111; margin-bottom: 10px; }
        
        table.items { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        table.items th { background-color: #f8fafc; color: #64748b; font-size: 10px; text-transform: uppercase; padding: 10px; border-bottom: 1px solid #e2e8f0; text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; }
        table.items td { padding: 12px 10px; border-bottom: 1px solid #f1f5f9; font-size: 11px; }
        .col-price, .col-qty, .col-total { text-align: {{ app()->getLocale() == 'ar' ? 'left' : 'right' }}; }
        
        .summary-box { width: 40%; float: {{ app()->getLocale() == 'ar' ? 'left' : 'right' }}; }
        .summary-row { width: 100%; padding: 8px 0; border-bottom: 1px solid #f1f5f9; clear: both; overflow: hidden; }
        .summary-label { float: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; font-size: 11px; color: #64748b; }
        .summary-value { float: {{ app()->getLocale() == 'ar' ? 'left' : 'right' }}; font-size: 12px; font-weight: bold; }
        .summary-total .summary-label { font-size: 14px; font-weight: bold; color: #1e3a8a; }
        .summary-total .summary-value { font-size: 16px; font-weight: bold; color: #1e3a8a; }
        
        .payments { margin-top: 50px; clear: both; }
        .payments h4 { font-size: 12px; color: #64748b; text-transform: uppercase; border-bottom: 1px solid #e2e8f0; padding-bottom: 5px; margin-bottom: 10px; }
        table.payments-table { width: 100%; border-collapse: collapse; font-size: 10px; }
        table.payments-table td { padding: 6px 0; border-bottom: 1px dashed #e2e8f0; }
        
        .footer { margin-top: 50px; text-align: center; font-size: 9px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 20px; clear: both; }
        .status-stamp { display: inline-block; padding: 5px 15px; border-radius: 4px; font-size: 14px; font-weight: bold; text-transform: uppercase; letter-spacing: 2px; border: 2px solid; margin-top: 10px; }
        .status-paid { color: #059669; border-color: #059669; }
        .status-overdue { color: #dc2626; border-color: #dc2626; }
        
        /* Utility */
        .clear { clear: both; }
    </style>
</head>
<body>

    <div class="header">
        <div class="firm-info">
            <div class="firm-name">{{ $tenant->name }}</div>
            <div>{{ $tenant->email ?? '' }}</div>
            <div>{{ $tenant->phone ?? '' }}</div>
            @if($tenant->tax_id)
                <div>Tax ID: {{ $tenant->tax_id }}</div>
            @endif
        </div>
        <div>
            <!-- Placeholder for Logo -->
            <h1 style="color: #1e3a8a; margin: 0; padding: 0; line-height: 1;">LexMorocco</h1>
        </div>
        <div class="clear"></div>
    </div>

    <div class="invoice-title">
        {{ __('cases.billing.table.invoice') }} #{{ $billing->invoice_number }}
        
        @if($billing->balance_due == 0)
            <span class="status-stamp status-paid" style="float: {{ app()->getLocale() == 'ar' ? 'left' : 'right' }};">{{ __('cases.billing.status.paid') }}</span>
        @elseif($billing->status == App\Enums\CaseBillingStatus::Overdue)
            <span class="status-stamp status-overdue" style="float: {{ app()->getLocale() == 'ar' ? 'left' : 'right' }};">{{ __('cases.billing.status.overdue') }}</span>
        @endif
        <div class="clear"></div>
    </div>

    <div class="info-grid">
        <div class="info-col">
            <div class="info-label">{{ __('cases.billing.table.client') }}</div>
            <div class="info-value">
                {{ $client->name }}<br>
                <span style="font-weight: normal; font-size: 11px; color: #666;">
                    {{ $client->email ?? '' }}<br>
                    {{ $client->phone ?? '' }}<br>
                    {{ $client->address ?? '' }}
                </span>
            </div>
            
            <div class="info-label" style="margin-top: 15px;">{{ __('cases.table.case_info') }}</div>
            <div class="info-value">
                {{ $case->title }}<br>
                <span style="font-weight: normal; font-size: 11px; color: #666;">REF-{{ str_pad($case->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>
        </div>
        <div class="info-col">
            <div class="info-label">{{ __('cases.table.dates') }}</div>
            <div class="info-value">
                <span style="font-weight: normal; font-size: 11px; color: #666;">{{ __('cases.info.started_at') }}:</span> {{ $billing->created_at->format('d/m/Y') }}<br>
                <span style="font-weight: normal; font-size: 11px; color: #666;">{{ __('cases.billing.form.due_date') }}:</span> <span style="color: {{ $billing->isOverdue() ? '#dc2626' : '#111' }}">{{ $billing->due_date ? $billing->due_date->format('d/m/Y') : 'N/A' }}</span>
            </div>
            
            @if($billing->description)
            <div class="info-label" style="margin-top: 15px;">{{ __('cases.billing.form.description') }}</div>
            <div class="info-value" style="font-weight: normal; font-size: 11px; color: #666;">
                {{ $billing->description }}
            </div>
            @endif
        </div>
        <div class="clear"></div>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>{{ __('cases.billing.table.description') }}</th>
                <th class="col-price">{{ __('cases.billing.table.price') }}</th>
                <th class="col-qty">{{ __('cases.billing.table.qty') }}</th>
                <th class="col-total">{{ __('cases.billing.table.total') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($billing->items as $item)
            <tr>
                <td>
                    <strong style="color: #1e3a8a;">{{ $item->type->label() }}</strong><br>
                    <span style="color: #666;">{{ $item->description }}</span>
                </td>
                <td class="col-price">{{ number_format($item->unit_price, 2) }}</td>
                <td class="col-qty">{{ $item->quantity }}</td>
                <td class="col-total font-bold">{{ number_format($item->total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary-box">
        <div class="summary-row">
            <div class="summary-label">{{ __('cases.billing.table.subtotal') }}</div>
            <div class="summary-value">{{ number_format($billing->subtotal, 2) }} {{ __('common.currency') }}</div>
        </div>
        @if($billing->tax_rate > 0)
        <div class="summary-row">
            <div class="summary-label">{{ __('cases.billing.table.tax') }} ({{ $billing->tax_rate }}%)</div>
            <div class="summary-value">{{ number_format($billing->tax_amount, 2) }} {{ __('common.currency') }}</div>
        </div>
        @endif
        <div class="summary-row summary-total">
            <div class="summary-label">{{ __('cases.billing.table.total_amount') }}</div>
            <div class="summary-value">{{ number_format($billing->total_amount, 2) }} {{ __('common.currency') }}</div>
        </div>
        
        <div class="summary-row" style="margin-top: 10px; border-top: 2px solid #e2e8f0; padding-top: 10px;">
            <div class="summary-label">{{ __('cases.billing.stats.collected') }}</div>
            <div class="summary-value" style="color: #059669;">- {{ number_format($billing->paid_amount, 2) }} {{ __('common.currency') }}</div>
        </div>
        <div class="summary-row">
            <div class="summary-label" style="font-weight: bold;">{{ __('cases.billing.table.balance') }}</div>
            <div class="summary-value" style="color: #dc2626; font-weight: bold;">{{ number_format($billing->balance_due, 2) }} {{ __('common.currency') }}</div>
        </div>
    </div>
    <div class="clear"></div>

    @if($billing->payments->count() > 0)
    <div class="payments">
        <h4>{{ __('cases.billing.payments.history') }}</h4>
        <table class="payments-table">
            @foreach($billing->payments as $payment)
            <tr>
                <td style="width: 25%;">{{ $payment->payment_date->format('d/m/Y') }}</td>
                <td style="width: 25%;">{{ $payment->payment_method->label() }}</td>
                <td style="width: 30%; color: #666;">{{ $payment->reference ?: '-' }}</td>
                <td style="width: 20%; text-align: {{ app()->getLocale() == 'ar' ? 'left' : 'right' }}; font-weight: bold; color: #059669;">{{ number_format($payment->amount, 2) }} MAD</td>
            </tr>
            @endforeach
        </table>
    </div>
    @endif

    <div class="footer">
        {{ __('cases.billing.table.invoice') }} généré électroniquement par LexMorocco Operating System.<br>
        {{ $tenant->name }} &copy; {{ date('Y') }}
    </div>

</body>
</html>
