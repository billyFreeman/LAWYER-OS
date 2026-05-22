<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        @font-face {
            font-family: 'Amiri';
            src: url({{ storage_path('fonts/amiri-regular.ttf') }}) format('truetype');
        }
        body {
            font-family: 'Amiri', serif;
            line-height: 1.6;
            color: #1A2B4B;
            margin: 0;
            padding: 40px;
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 2px solid #1A2B4B;
            padding-bottom: 20px;
        }
        .document-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .content {
            font-size: 14px;
            margin-bottom: 60px;
            min-height: 400px;
        }
        .signature-section {
            margin-top: 50px;
            page-break-inside: avoid;
        }
        .signature-grid {
            width: 100%;
            border-collapse: collapse;
        }
        .signature-box {
            width: 50%;
            vertical-align: top;
            padding: 20px;
            border: 1px solid #eee;
            background-color: #fcfcfc;
        }
        .signature-label {
            font-size: 12px;
            font-weight: bold;
            color: #666;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        .signature-image {
            max-width: 200px;
            max-height: 100px;
            display: block;
            margin: 10px 0;
        }
        .metadata {
            font-size: 10px;
            color: #999;
            margin-top: 5px;
        }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            font-size: 9px;
            color: #bbb;
            text-align: center;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
        .verification-badge {
            position: absolute;
            top: 40px;
            left: 40px;
            border: 2px solid #2E7D32;
            color: #2E7D32;
            padding: 5px 15px;
            border-radius: 5px;
            font-weight: bold;
            transform: rotate(-15deg);
            opacity: 0.8;
        }
        .qr-code {
            position: absolute;
            bottom: 60px;
            left: 40px;
            width: 80px;
            height: 80px;
        }
    </style>
</head>
<body>
    <div class="verification-badge">
        تم التوقيع إلكترونياً
    </div>

    <div class="header">
        <div class="document-title">{{ $document->name }}</div>
        <div style="font-size: 12px; color: #666;">رقم المرجع: {{ $document->uuid }}</div>
    </div>

    <div class="content">
        {!! $document->rendered_content !!}
    </div>

    <div class="signature-section">
        <table class="signature-grid">
            <tr>
                @foreach($signatures as $sig)
                <td class="signature-box">
                    <div class="signature-label">توقيع: {{ $sig->signer_name }}</div>
                    @if($sig->signature_path)
                        <img src="{{ storage_path('app/private/' . $sig->signature_path) }}" class="signature-image">
                    @else
                        <div style="font-size: 18px; font-style: italic; color: #1A2B4B; margin: 20px 0;">{{ $sig->signer_name }}</div>
                    @endif
                    <div class="metadata">
                        التاريخ: {{ $sig->signed_at->format('Y-m-d H:i:s') }}<br>
                        عنوان IP: {{ $sig->ip_address }}<br>
                        الرمز التسلسلي: {{ substr($sig->signature_hash, 0, 16) }}...
                    </div>
                </td>
                @if($loop->iteration % 2 == 0) </tr><tr> @endif
                @endforeach
            </tr>
        </table>
    </div>

    <div class="qr-code">
        <!-- QR placeholder -->
        <div style="width: 100%; height: 100%; background: #eee; display: flex; items-center; justify-center; font-size: 8px; text-align: center;">
            رمز التحقق<br>Verification QR
        </div>
    </div>

    <div class="footer">
        هذا المستند موقع إلكترونياً عبر منصة LexMorocco ومحمي بموجب القانون المغربي رقم 53.05 المتعلق بالتبادل الإلكتروني للمعطيات القانونية.
        <br>
        معرف المستند: {{ $document->uuid }} | البصمة الرقمية: {{ $document->signatures->last()?->signature_hash }}
    </div>
</body>
</html>
