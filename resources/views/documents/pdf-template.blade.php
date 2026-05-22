<!DOCTYPE html>
<html lang="{{ $locale ?? 'en' }}" dir="{{ ($locale ?? 'en') === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <title>{{ $title ?? 'Legal Document' }}</title>
    <style>
        /* Fonts handled by mPDF configuration */

        body {
            font-family: 'amiri', 'serif';
            font-size: 14px;
            color: #1a1a1a;
            line-height: 1.6;
            margin: 0;
            padding: 0;
        }

        [dir="rtl"] body {
            font-family: 'amiri', 'serif';
            text-align: right;
        }

        .container {
            width: 100%;
            padding: 40px;
        }

        .header {
            margin-bottom: 40px;
            border-bottom: 2px solid #031635;
            padding-bottom: 20px;
        }

        .header h1 {
            color: #031635;
            font-family: 'cairo', sans-serif;
            font-size: 24px;
            margin: 0;
            text-transform: uppercase;
        }

        .meta-info {
            margin-bottom: 30px;
            font-size: 12px;
            color: #666;
        }

        .content {
            margin-bottom: 50px;
            text-align: justify;
            white-space: pre-wrap;
        }

        .signature-section {
            margin-top: 80px;
            width: 100%;
        }

        .signature-grid {
            width: 100%;
            border-collapse: collapse;
        }

        .signature-box {
            width: 45%;
            border-top: 1px solid #ccc;
            padding-top: 10px;
            text-align: center;
        }

        .footer {
            position: fixed;
            bottom: 20px;
            width: 100%;
            text-align: center;
            font-size: 10px;
            color: #999;
        }

        /* RTL Specifics */
        [dir="rtl"] .signature-box {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Court Header Pack -->
        <div class="header">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;" class="{{ ($locale ?? 'en') === 'ar' ? 'flex-row-reverse' : '' }}">
                <div>
                    <div style="font-weight: bold; font-size: 16px;">{{ $metadata['tenant'] ?? '' }}</div>
                    <div style="font-size: 12px; color: #666;">{{ ($locale ?? 'en') === 'ar' ? 'هيئة المحامين' : 'Bar Association' }}</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-weight: bold; font-size: 18px;">{{ ($locale ?? 'en') === 'ar' ? 'المملكة المغربية' : 'Kingdom of Morocco' }}</div>
                    <div style="font-size: 14px;">{{ ($locale ?? 'en') === 'ar' ? 'وزارة العدل' : 'Ministry of Justice' }}</div>
                    <div style="font-size: 14px; font-weight: bold; margin-top: 5px;">{{ $court_name ?? '' }}</div>
                </div>
            </div>
            <h1 style="text-align: center; border-top: 1px solid #eee; padding-top: 15px; margin-top: 15px;">{{ $title }}</h1>
        </div>

        <div class="meta-info">
            <table style="width: 100%;">
                <tr>
                    <td style="text-align: {{ ($locale ?? 'en') === 'ar' ? 'right' : 'left' }};">
                        <strong>{{ ($locale ?? 'en') === 'ar' ? 'التاريخ' : 'Date' }}:</strong> {{ now()->format('Y-m-d') }}<br>
                        <strong>{{ ($locale ?? 'en') === 'ar' ? 'المرجع' : 'Reference' }}:</strong> {{ $reference ?? 'N/A' }}
                    </td>
                    <td style="text-align: {{ ($locale ?? 'en') === 'ar' ? 'left' : 'right' }};">
                        <strong>{{ ($locale ?? 'en') === 'ar' ? 'العميل' : 'Client' }}:</strong> {{ $client_name ?? 'N/A' }}
                    </td>
                </tr>
            </table>
        </div>

        <div class="content">
            {!! $content !!}
        </div>

        <!-- Signature Positioning Engine -->
        <div class="signature-section" style="margin-top: 100px;">
            <table class="signature-grid">
                <tr>
                    @php
                        $sigPos = $signature_position ?? 'split'; // Default to split
                    @endphp

                    @if($sigPos === 'split' || $sigPos === 'right')
                    <td class="signature-box" style="width: {{ $sigPos === 'right' ? '100%' : '45%' }}; {{ ($locale ?? 'en') === 'ar' ? 'text-align: right;' : 'text-align: left;' }}">
                        <strong>{{ ($locale ?? 'en') === 'ar' ? 'توقيع وختم المحامي' : 'Lawyer Signature & Stamp' }}</strong>
                        <div style="height: 80px;"></div>
                        <div style="font-size: 12px;">{{ $metadata['tenant'] ?? '' }}</div>
                    </td>
                    @endif

                    @if($sigPos === 'split')
                    <td style="width: 10%;"></td>
                    @endif

                    @if($sigPos === 'split' || $sigPos === 'left')
                    <td class="signature-box" style="width: {{ $sigPos === 'left' ? '100%' : '45%' }}; {{ ($locale ?? 'en') === 'ar' ? 'text-align: left;' : 'text-align: right;' }}">
                        <strong>{{ ($locale ?? 'en') === 'ar' ? 'توقيع العميل' : 'Client Signature' }}</strong>
                        <div style="height: 80px;"></div>
                    </td>
                    @endif
                </tr>
            </table>
        </div>

        <div class="footer">
            <div style="margin-bottom: 5px;">
                LexMorocco - {{ ($locale ?? 'en') === 'ar' ? 'وثيقة رسمية تم إنشاؤها عبر منصة LexMorocco' : 'Official Document generated via LexMorocco Platform' }}
            </div>
            @if(isset($metadata))
                <div style="font-size: 8px; color: #bbb;">
                    UUID: {{ $metadata['uuid'] }} | 
                    {{ ($locale ?? 'en') === 'ar' ? 'الإصدار' : 'Version' }}: {{ $metadata['template_version'] }} | 
                    {{ ($locale ?? 'en') === 'ar' ? 'بواسطة' : 'By' }}: {{ $metadata['tenant'] }} | 
                    {{ $metadata['generated_at'] }}
                </div>
            @endif
            <div style="margin-top: 5px; font-weight: bold; color: #031635;">
                Generated securely بواسطة LexMorocco
            </div>
        </div>
    </div>
</body>
</html>
