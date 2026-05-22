<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body {
            font-family: 'Amiri', serif;
            line-height: 1.6;
            color: #1A2B4B;
            padding: 40px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #1A2B4B;
            margin-bottom: 30px;
            padding-bottom: 20px;
        }
        .title {
            font-size: 22px;
            font-weight: bold;
            color: #1A2B4B;
        }
        .section-title {
            background-color: #f8f9fa;
            padding: 5px 10px;
            font-weight: bold;
            font-size: 14px;
            margin-top: 20px;
            border-right: 4px solid #1A2B4B;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .info-table td {
            padding: 8px;
            border-bottom: 1px solid #eee;
            font-size: 12px;
        }
        .label {
            font-weight: bold;
            width: 30%;
            color: #666;
        }
        .timeline {
            margin-top: 20px;
        }
        .event {
            border-bottom: 1px solid #f0f0f0;
            padding: 10px 0;
        }
        .event-time {
            font-size: 10px;
            color: #999;
        }
        .event-details {
            font-size: 12px;
        }
        .footer {
            margin-top: 50px;
            font-size: 10px;
            text-align: center;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">شهادة مراجعة التوقيع الإلكتروني</div>
        <div style="font-size: 12px;">LexMorocco Legal E-Signature Audit Certificate</div>
    </div>

    <div class="section-title">معلومات المستند</div>
    <table class="info-table">
        <tr>
            <td class="label">اسم المستند:</td>
            <td>{{ $document->name }}</td>
        </tr>
        <tr>
            <td class="label">المعرف الفريد:</td>
            <td>{{ $document->uuid }}</td>
        </tr>
        <tr>
            <td class="label">تاريخ الإنشاء:</td>
            <td>{{ $document->created_at->format('Y-m-d H:i:s') }}</td>
        </tr>
    </table>

    <div class="section-title">تفاصيل الموقعين</div>
    @foreach($document->signatures as $sig)
    <table class="info-table" style="margin-bottom: 20px; background-color: #fcfcfc;">
        <tr>
            <td class="label">اسم الموقع:</td>
            <td style="font-weight: bold;">{{ $sig->signer_name }}</td>
        </tr>
        <tr>
            <td class="label">البريد الإلكتروني:</td>
            <td>{{ $sig->signer_email }}</td>
        </tr>
        <tr>
            <td class="label">تاريخ التوقيع:</td>
            <td>{{ $sig->signed_at->format('Y-m-d H:i:s') }}</td>
        </tr>
        <tr>
            <td class="label">عنوان IP:</td>
            <td>{{ $sig->ip_address }}</td>
        </tr>
        <tr>
            <td class="label">البصمة الرقمية:</td>
            <td style="font-family: monospace; font-size: 10px;">{{ $sig->signature_hash }}</td>
        </tr>
    </table>
    @endforeach

    <div class="section-title">سجل الأحداث (Audit Trail)</div>
    <div class="timeline">
        @foreach($document->signatureEvents()->orderBy('created_at', 'asc')->get() as $event)
        <div class="event">
            <span class="event-time">{{ $event->created_at->format('Y-m-d H:i:s') }}</span><br>
            <span class="event-details">
                <strong>{{ strtoupper($event->event_type) }}</strong>: 
                @if($event->actor_name) بواسطة {{ $event->actor_name }} @endif
                ({{ $event->ip_address }})
            </span>
        </div>
        @endforeach
    </div>

    <div class="footer">
        هذه الشهادة تثبت صحة ونزاهة عملية التوقيع الإلكتروني التي تمت عبر منصة LexMorocco.
        <br>
        المستند والعملية يتوافقان مع متطلبات القانون المغربي رقم 53.05.
    </div>
</body>
</html>
