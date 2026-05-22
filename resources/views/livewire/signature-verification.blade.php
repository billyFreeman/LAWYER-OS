<div class="min-h-screen bg-slate-50 flex flex-col items-center justify-center p-4 sm:p-6" dir="rtl">
    <div class="w-full max-w-xl bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-100">
        
        <div class="bg-[#1A2B4B] p-8 text-white text-center">
            <h1 class="text-2xl font-black mb-2">التحقق من صحة المستند</h1>
            <p class="text-blue-100 text-sm opacity-80">LexMorocco Integrity Verification</p>
        </div>

        <div class="p-8">
            @if(!$isValid)
                <div class="text-center py-12">
                    <div class="w-20 h-20 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="material-symbols-outlined text-4xl">block</span>
                    </div>
                    <h2 class="text-xl font-bold text-slate-800 mb-2">مستند غير معروف</h2>
                    <p class="text-slate-500">البصمة الرقمية التي تحاول التحقق منها غير موجودة في سجلاتنا.</p>
                </div>
            @else
                <div class="space-y-8">
                    <!-- Status Badge -->
                    <div class="flex flex-col items-center justify-center text-center">
                        @if($integrityCheck)
                            <div class="w-20 h-20 bg-emerald-50 text-emerald-500 rounded-full flex items-center justify-center mb-4">
                                <span class="material-symbols-outlined text-4xl">verified</span>
                            </div>
                            <div class="px-4 py-1.5 bg-emerald-100 text-emerald-700 rounded-full text-xs font-black uppercase tracking-wider mb-2">
                                مستند أصلي وموثق
                            </div>
                            <h2 class="text-xl font-bold text-slate-800">تم التحقق من النزاهة</h2>
                        @else
                            <div class="w-20 h-20 bg-amber-50 text-amber-500 rounded-full flex items-center justify-center mb-4">
                                <span class="material-symbols-outlined text-4xl">warning</span>
                            </div>
                            <div class="px-4 py-1.5 bg-amber-100 text-amber-700 rounded-full text-xs font-black uppercase tracking-wider mb-2">
                                تنبيه: فشل التحقق
                            </div>
                            <h2 class="text-xl font-bold text-slate-800">المستند قد تم تعديله</h2>
                        @endif
                    </div>

                    <!-- Details Grid -->
                    <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100 space-y-4">
                        <div class="flex items-center justify-between py-2 border-b border-slate-200">
                            <span class="text-xs text-slate-400 font-bold uppercase tracking-wider">اسم المستند</span>
                            <span class="text-sm font-bold text-slate-800">{{ $signature->document->name }}</span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-slate-200">
                            <span class="text-xs text-slate-400 font-bold uppercase tracking-wider">الموقع</span>
                            <span class="text-sm font-bold text-slate-800">{{ $signature->signer_name }}</span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-slate-200">
                            <span class="text-xs text-slate-400 font-bold uppercase tracking-wider">تاريخ التوقيع</span>
                            <span class="text-sm font-bold text-slate-800">{{ $signature->signed_at->format('Y-m-d H:i:s') }}</span>
                        </div>
                        <div class="flex items-center justify-between py-2">
                            <span class="text-xs text-slate-400 font-bold uppercase tracking-wider">بصمة SHA256</span>
                            <span class="text-[10px] font-mono text-slate-600 break-all max-w-[200px]">{{ $signature->signature_hash }}</span>
                        </div>
                    </div>

                    @if($integrityCheck)
                        <div class="bg-blue-50 p-4 rounded-xl border border-blue-100 flex items-start gap-3">
                            <span class="material-symbols-outlined text-primary text-xl">info</span>
                            <p class="text-xs text-blue-800 font-medium leading-relaxed">
                                هذا المستند مطابق تماماً للنسخة التي تم توقيعها إلكترونياً. لم يتم إجراء أي تعديل على الملف منذ لحظة التوقيع.
                            </p>
                        </div>
                    @else
                        <div class="bg-red-50 p-4 rounded-xl border border-red-100 flex items-start gap-3">
                            <span class="material-symbols-outlined text-red-600 text-xl">gpp_maybe</span>
                            <p class="text-xs text-red-800 font-medium leading-relaxed">
                                تحذير: هذا المستند لا يتطابق مع البصمة الرقمية المسجلة. يرجى عدم الاعتماد على هذا الملف لأي غرض قانوني.
                            </p>
                        </div>
                    @endif

                    <div class="text-center pt-4">
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Powered by LexMorocco Enterprise Security</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
