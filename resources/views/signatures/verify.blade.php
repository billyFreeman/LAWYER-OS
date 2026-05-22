<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>التحقق من التوقيع - LexMorocco</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Amiri&family=Inter:wght@400;700&family=Manrope:wght@800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
    </style>
</head>
<body class="antialiased min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-xl bg-white rounded-3xl shadow-2xl overflow-hidden border border-emerald-100 p-8 text-center">
        <div class="mb-6 flex justify-center">
            <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600">
                <span class="material-symbols-outlined text-4xl">verified_user</span>
            </div>
        </div>
        
        <h1 class="text-3xl font-black text-slate-900 mb-2">توقيع موثق</h1>
        <p class="text-slate-500 mb-8">تم التحقق من صحة هذا المستند وتوقيعه إلكترونياً عبر منصة LexMorocco</p>
        
        <div class="space-y-4 text-start bg-slate-50 p-6 rounded-2xl border border-slate-100 mb-8">
            <div class="flex justify-between border-b border-slate-200 pb-2">
                <span class="text-xs text-slate-400 font-bold uppercase">المستند</span>
                <span class="text-sm font-bold text-slate-900">{{ $signature->document->name }}</span>
            </div>
            <div class="flex justify-between border-b border-slate-200 pb-2">
                <span class="text-xs text-slate-400 font-bold uppercase">الموقع</span>
                <span class="text-sm font-bold text-slate-900">{{ $signature->signer_name }}</span>
            </div>
            <div class="flex justify-between border-b border-slate-200 pb-2">
                <span class="text-xs text-slate-400 font-bold uppercase">التاريخ</span>
                <span class="text-sm font-bold text-slate-900">{{ $signature->signed_at->format('Y-m-d H:i') }}</span>
            </div>
            <div class="flex flex-col gap-1">
                <span class="text-xs text-slate-400 font-bold uppercase">البصمة الرقمية (SHA256)</span>
                <code class="text-[10px] bg-white p-2 rounded border border-slate-200 break-all text-emerald-700 font-mono">{{ $signature->file_hash }}</code>
            </div>
        </div>
        
        <div class="flex gap-4">
            <a href="{{ route('signature.download', ['locale' => app()->getLocale(), 'uuid' => $signature->uuid]) }}" class="flex-1 bg-primary text-white py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all active:scale-95">
                تحميل المستند الموقع
            </a>
        </div>
        
        <p class="mt-8 text-[10px] text-slate-400 uppercase tracking-widest font-black">Powered by LexMorocco Secure Audit</p>
    </div>
</body>
</html>
