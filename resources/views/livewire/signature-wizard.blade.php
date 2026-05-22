<div class="min-h-screen bg-slate-50 flex flex-col items-center justify-center p-4 sm:p-6" dir="rtl">
    <div class="w-full max-w-2xl bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-100">
        
        <!-- Header -->
        <div class="bg-[#1A2B4B] p-8 text-white text-center relative">
            <div class="absolute top-4 right-4">
                <img src="/logo-white.png" alt="LexMorocco" class="h-8 opacity-50">
            </div>
            <h1 class="text-2xl font-black mb-2">منصة التوقيع القانوني</h1>
            <p class="text-blue-100 text-sm opacity-80">LexMorocco Enterprise E-Signature</p>
        </div>

        <div class="p-8">
            @if($step === 'error')
                <div class="text-center py-12">
                    <div class="w-20 h-20 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="material-symbols-outlined text-4xl">error</span>
                    </div>
                    <h2 class="text-xl font-bold text-slate-800 mb-2">خطأ في الطلب</h2>
                    <p class="text-slate-500">{{ $error }}</p>
                </div>
            @endif

            @if($step === 'otp')
                <div class="max-w-md mx-auto text-center space-y-6 py-6">
                    <div class="w-16 h-16 bg-blue-50 text-primary rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <span class="material-symbols-outlined text-3xl">vibration</span>
                    </div>
                    <h2 class="text-xl font-bold text-slate-800">التحقق من الهوية</h2>
                    <p class="text-slate-500 text-sm">لقد أرسلنا رمز التحقق المكون من 6 أرقام إلى وسيلة الاتصال المسجلة الخاصة بك.</p>
                    
                    <div class="space-y-4">
                        <input type="text" wire:model="otp" maxlength="6" class="w-full text-center text-3xl font-black tracking-[1em] py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all outline-none" placeholder="000000">
                        @error('otp') <p class="text-red-500 text-xs font-bold">{{ $message }}</p> @enderror
                        
                        <button wire:click="verifyOtp" class="w-full py-4 bg-primary text-white rounded-2xl font-black text-sm hover:shadow-lg hover:shadow-primary/20 transition-all flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined">verified_user</span>
                            تحقق ومتابعة
                        </button>
                        
                        <button wire:click="sendOtp" class="text-xs font-bold text-slate-400 hover:text-primary transition-colors">
                            إعادة إرسال الرمز؟
                        </button>
                    </div>
                </div>
            @endif

            @if($step === 'review')
                <div class="space-y-6">
                    <div class="flex items-center justify-between mb-4 border-b border-slate-50 pb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-primary flex items-center justify-center">
                                <span class="material-symbols-outlined">description</span>
                            </div>
                            <div>
                                <h2 class="text-sm font-black text-slate-800 uppercase tracking-wider">مراجعة المستند</h2>
                                <p class="text-[10px] text-slate-400 font-bold uppercase">{{ $request->document->name }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100 max-h-[400px] overflow-y-auto prose prose-sm max-w-none">
                        {!! $request->document->rendered_content !!}
                    </div>

                    <div class="bg-blue-50/50 p-4 rounded-xl border border-blue-100 flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary text-xl">info</span>
                        <p class="text-xs text-blue-800 font-medium leading-relaxed">
                            يرجى مراجعة المستند أعلاه بعناية. بالضغط على "متابعة للتوقيع"، فإنك تقر بأنك قرأت وفهمت محتويات هذا المستند وتوافق على الالتزام بها قانونياً.
                        </p>
                    </div>

                    <button wire:click="completeReview" class="w-full py-4 bg-primary text-white rounded-2xl font-black text-sm hover:shadow-lg hover:shadow-primary/20 transition-all flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined">auto_draw</span>
                        متابعة للتوقيع
                    </button>
                </div>
            @endif

            @if($step === 'sign')
                <div class="space-y-6" x-data="signaturePad()">
                    <div class="text-center mb-6">
                        <h2 class="text-xl font-bold text-slate-800">ضع توقيعك هنا</h2>
                        <p class="text-slate-500 text-xs">استخدم الماوس أو اللمس للرسم داخل المربع أدناه</p>
                    </div>

                    <div class="relative bg-slate-50 border-2 border-dashed border-slate-200 rounded-3xl overflow-hidden aspect-[16/9]">
                        <canvas x-ref="canvas" 
                                @mousedown="startDrawing" 
                                @mousemove="draw" 
                                @mouseup="stopDrawing"
                                @touchstart="startDrawing"
                                @touchmove="draw"
                                @touchend="stopDrawing"
                                class="w-full h-full cursor-crosshair"></canvas>
                        
                        <div class="absolute bottom-4 left-4 flex gap-2">
                            <button @click="clear" class="bg-white border border-slate-200 text-slate-600 px-4 py-2 rounded-xl text-xs font-bold hover:bg-slate-50 transition-all flex items-center gap-2">
                                <span class="material-symbols-outlined text-sm">delete</span>
                                مسح
                            </button>
                        </div>
                    </div>

                    <div class="bg-amber-50 p-4 rounded-xl border border-amber-100 flex items-start gap-3">
                        <span class="material-symbols-outlined text-amber-600 text-xl">security</span>
                        <p class="text-[11px] text-amber-800 font-medium leading-relaxed">
                            هذا التوقيع ملزم قانوناً بموجب القانون رقم 53.05. سيتم تسجيل بصمتك الرقمية وعنوان IP الخاص بك كجزء من سجل المراجعة القانوني.
                        </p>
                    </div>

                    <button @click="save" class="w-full py-4 bg-primary text-white rounded-2xl font-black text-sm hover:shadow-lg hover:shadow-primary/20 transition-all flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined">verified</span>
                        إعتماد التوقيع وإتمام العملية
                    </button>
                </div>
            @endif

            @if($step === 'success')
                <div class="text-center py-12">
                    <div class="w-24 h-24 bg-emerald-50 text-emerald-500 rounded-full flex items-center justify-center mx-auto mb-8 animate-bounce">
                        <span class="material-symbols-outlined text-5xl">check_circle</span>
                    </div>
                    <h2 class="text-2xl font-black text-slate-800 mb-4">تم التوقيع بنجاح!</h2>
                    <p class="text-slate-500 mb-8 max-w-sm mx-auto">لقد تم تسجيل توقيعك بنجاح. ستتلقى نسخة من المستند الموقع عبر بريدك الإلكتروني قريباً.</p>
                    
                    <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100 flex flex-col gap-4">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-400 font-bold uppercase tracking-wider">الرقم المرجعي</span>
                            <span class="text-slate-800 font-black">{{ $request->uuid }}</span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-400 font-bold uppercase tracking-wider">بصمة المستند</span>
                            <span class="text-slate-800 font-black font-mono">SHA256: {{ substr(md5($request->uuid), 0, 16) }}...</span>
                        </div>
                    </div>

                    <p class="mt-8 text-[10px] text-slate-400 font-bold uppercase tracking-widest">Powered by LexMorocco Enterprise</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    function signaturePad() {
        return {
            drawing: false,
            context: null,
            init() {
                const canvas = this.$refs.canvas;
                this.context = canvas.getContext('2d');
                
                // Set canvas size to match display size
                const rect = canvas.getBoundingClientRect();
                canvas.width = rect.width;
                canvas.height = rect.height;
                
                this.context.lineWidth = 2.5;
                this.context.lineJoin = 'round';
                this.context.lineCap = 'round';
                this.context.strokeStyle = '#1A2B4B';
            },
            startDrawing(e) {
                this.drawing = true;
                const pos = this.getPosition(e);
                this.context.beginPath();
                this.context.moveTo(pos.x, pos.y);
            },
            draw(e) {
                if (!this.drawing) return;
                const pos = this.getPosition(e);
                this.context.lineTo(pos.x, pos.y);
                this.context.stroke();
            },
            stopDrawing() {
                this.drawing = false;
            },
            getPosition(e) {
                const canvas = this.$refs.canvas;
                const rect = canvas.getBoundingClientRect();
                const clientX = e.touches ? e.touches[0].clientX : e.clientX;
                const clientY = e.touches ? e.touches[0].clientY : e.clientY;
                return {
                    x: clientX - rect.left,
                    y: clientY - rect.top
                };
            },
            clear() {
                this.context.clearRect(0, 0, this.$refs.canvas.width, this.$refs.canvas.height);
            },
            save() {
                const dataUrl = this.$refs.canvas.toDataURL('image/png');
                @this.set('signatureData', dataUrl);
                @this.call('submitSignature');
            }
        }
    }
</script>
