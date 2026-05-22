<div class="w-full h-full flex flex-col bg-slate-50 text-slate-800 overflow-hidden" 
     dir="rtl"
     x-data="{ 
         cameraActive: false, 
         stream: null, 
         activeSlot: 'front', 
         frontPreview: null, 
         backPreview: null,
         initCamera(slot) {
             this.activeSlot = slot;
             navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } })
                 .then(s => {
                     this.stream = s;
                     this.$refs.video.srcObject = s;
                     this.cameraActive = true;
                 })
                 .catch(err => {
                     alert('تعذر فتح الكاميرا: ' + err.message);
                 });
         }, 
         capture() {
             let canvas = document.createElement('canvas');
             canvas.width = $refs.video.videoWidth;
             canvas.height = $refs.video.videoHeight;
             canvas.getContext('2d').drawImage($refs.video, 0, 0);
             let dataUrl = canvas.toDataURL('image/png');
             
             if (this.activeSlot === 'front') {
                 this.frontPreview = dataUrl;
                 @this.triggerCameraCaptureFront(dataUrl);
             } else {
                 this.backPreview = dataUrl;
                 @this.triggerCameraCaptureBack(dataUrl);
             }
             this.stopCamera();
         }, 
         stopCamera() {
             if (this.stream) {
                 this.stream.getTracks().forEach(track => track.stop());
             }
             this.cameraActive = false;
         } 
     }">

    <style>
        @keyframes scan {
            0% { top: 0%; opacity: 0.3; }
            50% { top: 100%; opacity: 1; }
            100% { top: 0%; opacity: 0.3; }
        }
        .scan-line {
            position: absolute;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(to right, transparent, #10b981, transparent);
            box-shadow: 0 0 8px #10b981;
            animation: scan 3s infinite linear;
            pointer-events: none;
        }
    </style>

    <!-- Success and Error Notifications (Density Optimized) -->
    @if (session()->has('success'))
        <div class="mx-4 mt-4 p-3 bg-emerald-50 border-r-4 border-emerald-500 rounded-xl flex items-center gap-2.5 shadow-sm animate-in fade-in slide-in-from-top-4 duration-300">
            <span class="material-symbols-outlined text-emerald-600 text-sm">check_circle</span>
            <p class="text-xs font-bold text-emerald-800">{{ session('success') }}</p>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mx-4 mt-4 p-3 bg-rose-50 border-r-4 border-rose-500 rounded-xl flex items-center gap-2.5 shadow-sm animate-in fade-in slide-in-from-top-4 duration-300">
            <span class="material-symbols-outlined text-rose-600 text-sm">error</span>
            <p class="text-xs font-bold text-rose-800">{{ session('error') }}</p>
        </div>
    @endif

    <!-- Main Workspace body: Responsive 3-column Split Dashboard -->
    <div class="flex-1 grid grid-cols-1 lg:grid-cols-12 gap-4 p-4 overflow-hidden min-h-0">
        
        @if(!$isManual)
        <!-- ========================================================
             COLUMN 1: KYC DOCUMENT ACQUISITION & CAPTURE PORT
             ======================================================== -->
        <div class="lg:col-span-4 flex flex-col h-full overflow-hidden min-h-0 bg-white border border-slate-100 rounded-2xl shadow-sm">
            <!-- Column Header -->
            <div class="flex-shrink-0 border-b border-slate-100 px-4 py-3 bg-slate-50/50 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#1A2B4B] text-base font-bold">document_scanner</span>
                    <h4 class="text-[11px] font-black text-[#1A2B4B] uppercase tracking-wider">الخطوة 1: استلام الوثائق والمسح الضوئي</h4>
                </div>
                <span class="text-[8px] font-black bg-[#1A2B4B]/10 text-[#1A2B4B] px-2 py-0.5 rounded-full uppercase tracki            <!-- Scrollable Body Content -->
            <div class="flex-1 overflow-y-auto p-4 space-y-4 min-h-0">
                <!-- ID Card Front Slot -->
                <div class="space-y-1.5">
                    <div class="flex justify-between items-center">
                        <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest">الوجه الأمامي للبطاقة الوطنية (Front CIN)</label>
                        @if($uploadedFrontPath || $cin_front)
                            <span class="text-[8px] font-black text-emerald-600 flex items-center gap-1">
                                <span class="w-1 h-1 rounded-full bg-emerald-500 animate-ping"></span>
                                جاهز للتحليل
                            </span>
                        @endif
                    </div>
                    <div class="relative border border-dashed border-slate-200 hover:border-[#1A2B4B]/30 rounded-xl p-3 transition-all bg-slate-50/20 text-center cursor-pointer group flex flex-col items-center justify-center h-[20vh] min-h-[90px] max-h-[130px] overflow-hidden">
                        @if($cin_front)
                            @if($this->getFrontPreviewUrl())
                                <img src="{{ $this->getFrontPreviewUrl() }}" class="h-full max-h-[120px] rounded-lg object-contain relative z-10 animate-in zoom-in-95 duration-200" />
                            @else
                                <div class="flex flex-col items-center">
                                    <span class="material-symbols-outlined text-3xl text-emerald-500 mb-1">description</span>
                                    <span class="text-[10px] font-bold text-emerald-700">مستند الوجه الأمامي</span>
                                </div>
                            @endif
                            @if($processingStatus === 'processing')
                                <div class="scan-line"></div>
                            @endif
                        @elseif($uploadedFrontPath)
                            <div class="flex flex-col items-center">
                                <span class="material-symbols-outlined text-3xl text-emerald-500 mb-1">check_circle</span>
                                <span class="text-[10px] font-bold text-emerald-700">تم تسجيل الوثيقة</span>
                            </div>
                        @else
                            <input type="file" wire:model="cin_front" class="absolute inset-0 opacity-0 cursor-pointer z-20">
                            <span class="material-symbols-outlined text-3xl text-slate-300 group-hover:text-[#1A2B4B] transition-colors mb-1">badge</span>
                            <p class="text-[10px] font-bold text-slate-600">اسحب أو تصفح الوجه الأمامي</p>
                            <p class="text-[8px] text-slate-400">JPEG, PNG up to 12MB</p>
                        @endif
                    </div>
                    <div class="flex gap-2">
                        <button type="button" @click="initCamera('front')" class="w-full py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[9px] rounded-lg transition-all flex items-center justify-center gap-1 shadow-sm">
                            <span class="material-symbols-outlined text-xs">photo_camera</span>
                            فتح الكاميرا
                        </button>
                    </div>
                </div>

                <!-- ID Card Back Slot -->
                <div class="space-y-1.5 pt-3 border-t border-slate-100">
                    <div class="flex justify-between items-center">
                        <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest">الوجه الخلفي للبطاقة الوطنية (Back CIN)</label>
                        @if($uploadedBackPath || $cin_back)
                            <span class="text-[8px] font-black text-emerald-600 flex items-center gap-1">
                                <span class="w-1 h-1 rounded-full bg-emerald-500 animate-ping"></span>
                                جاهز للتحليل
                            </span>
                        @endif
                    </div>
                    <div class="relative border border-dashed border-slate-200 hover:border-[#1A2B4B]/30 rounded-xl p-3 transition-all bg-slate-50/20 text-center cursor-pointer group flex flex-col items-center justify-center h-[20vh] min-h-[90px] max-h-[130px] overflow-hidden">
                        @if($cin_back)
                            @if($this->getBackPreviewUrl())
                                <img src="{{ $this->getBackPreviewUrl() }}" class="h-full max-h-[120px] rounded-lg object-contain relative z-10 animate-in zoom-in-95 duration-200" />
                            @else
                                <div class="flex flex-col items-center">
                                    <span class="material-symbols-outlined text-3xl text-emerald-500 mb-1">description</span>
                                    <span class="text-[10px] font-bold text-emerald-700">مستند الوجه الخلفي</span>
                                </div>
                            @endif
                            @if($processingStatus === 'processing')
                                <div class="scan-line"></div>
                            @endif
                        @elseif($uploadedBackPath)
                            <div class="flex flex-col items-center">
                                <span class="material-symbols-outlined text-3xl text-emerald-500 mb-1">check_circle</span>
                                <span class="text-[10px] font-bold text-emerald-700">تم تسجيل الوثيقة</span>
                            </div>
                        @else
                            <input type="file" wire:model="cin_back" class="absolute inset-0 opacity-0 cursor-pointer z-20">
                            <span class="material-symbols-outlined text-3xl text-slate-300 group-hover:text-[#1A2B4B] transition-colors mb-1">style</span>
                            <p class="text-[10px] font-bold text-slate-600">اسحب أو تصفح الوجه الخلفي</p>
                            <p class="text-[8px] text-slate-400">JPEG, PNG up to 12MB</p>
                        @endif
                    </div>
                    <div class="flex gap-2">
                        <button type="button" @click="initCamera('back')" class="w-full py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[9px] rounded-lg transition-all flex items-center justify-center gap-1 shadow-sm">
                            <span class="material-symbols-outlined text-xs">photo_camera</span>
                            فتح الكاميرا
                        </button>
                    </div>
                </div>
            </div>

            <!-- Sticky Actions Footer (Fixed Height, Density Optimized) -->
            <div class="flex-shrink-0 border-t border-slate-100 p-3 bg-slate-50 flex items-center justify-center mt-auto lg:mt-0">
                @if($processingStatus === 'idle')
                    <button type="button" 
                            wire:click="startOcrProcessing" 
                            class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-black text-[10px] rounded-xl shadow-md transition-all flex items-center justify-center gap-1.5 uppercase tracking-widest">
                        <span class="material-symbols-outlined text-sm animate-pulse text-amber-300">smart_toy</span>
                        تشغيل معالجة وتحليل الذكاء الاصطناعي
                    </button>
                @else
                    <button type="button" 
                            wire:click="retryIntake" 
                            class="w-full py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-black text-[10px] rounded-xl transition-all flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-sm">cached</span>
                        إعادة تحميل مستند جديد
                    </button>
                @endif
            </div>

            <!-- Viewfinder Modal Overlay -->
            <div x-show="cameraActive" class="fixed inset-0 z-[200] bg-[#1A2B4B]/80 backdrop-blur-md flex flex-col items-center justify-center p-4" x-cloak>
                <div class="bg-white rounded-2xl p-5 w-full max-w-md shadow-2xl relative">
                    <h4 class="text-xs font-black text-[#1A2B4B] uppercase mb-3 text-center">
                        كاميرا التحقق الرقمي: 
                        <span x-text="activeSlot === 'front' ? 'الوجه الأمامي' : 'الوجه الخلفي'" class="text-emerald-500 font-bold"></span>
                    </h4>
                    <div class="relative rounded-xl overflow-hidden bg-black aspect-video mb-4">
                        <video x-ref="video" autoplay playsinline class="w-full h-full object-cover"></video>
                        <div class="absolute inset-4 border border-dashed border-white/50 rounded pointer-events-none flex items-center justify-center">
                            <span class="text-[9px] text-white/70 bg-black/40 px-2 py-0.5 rounded uppercase font-black">ضع البطاقة داخل الإطار</span>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" @click="stopCamera()" class="flex-1 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[10px] rounded-lg transition-all">إلغاء</button>
                        <button type="button" @click="capture()" class="flex-1 py-2 bg-[#1A2B4B] text-white font-bold text-[10px] rounded-lg transition-all flex items-center justify-center gap-1.5">
                            <span class="material-symbols-outlined text-xs">photo_camera</span>
                            التقاط وحفظ
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================================
             COLUMN 2: AI REVIEW & COMPARATIVE VERIFICATION WORKBENCH
             ======================================================== -->
        <div class="lg:col-span-4 flex flex-col h-full overflow-hidden min-h-0 bg-white border border-slate-100 rounded-2xl shadow-sm">
            <!-- Column Header -->
            <div class="flex-shrink-0 border-b border-slate-100 px-4 py-3 bg-slate-50/50 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#1A2B4B] text-base font-bold">fact_check</span>
                    <h4 class="text-[11px] font-black text-[#1A2B4B] uppercase tracking-wider">الخطوة 2: منصة تدقيق ومطابقة الكيانات</h4>
                </div>
                @if ($processingStatus === 'completed' && !empty($suggestions))
                    <button type="button" wire:click="applyAllSuggestions" class="text-[8px] font-black text-emerald-600 hover:underline flex items-center gap-0.5 uppercase tracking-wider">
                        <span class="material-symbols-outlined text-xs">done_all</span>
                        اعتماد الكل
                    </button>
                @endif
            </div>

            <!-- Scrollable Body Content -->
            <div class="flex-1 overflow-y-auto p-4 space-y-3 min-h-0">
                @if ($processingStatus === 'processing')
                    <div class="flex-1 flex flex-col items-center justify-center text-center py-12 h-full" wire:poll.2s="checkProcessingStatus">
                        <div class="w-10 h-10 border-4 border-slate-100 border-t-emerald-500 rounded-full animate-spin mb-3"></div>
                        <p class="text-[11px] font-black text-slate-800">جاري الاتصال بقنوات التشفير والمعالجة...</p>
                        <p class="text-[8px] text-slate-400 mt-0.5">تطبيق البصمة الثنائية وربط الكيانات القانونية</p>
                        
                        <!-- Premium Pipeline Progression -->
                        <div class="mt-4 w-full max-w-[150px] bg-slate-100 rounded-full h-1 overflow-hidden">
                            <div class="bg-emerald-500 h-full transition-all duration-500" style="width: {{ $processingStage * 16.6 }}%"></div>
                        </div>
                    </div>
                @elseif ($processingStatus === 'completed' && !empty($suggestions))
                    <!-- Confidence Summary Banner -->
                    <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 flex items-center justify-between mb-2">
                        <div>
                            <h5 class="text-[8px] font-black text-slate-400 uppercase tracking-wider">متوسط جودة الاستخلاص</h5>
                            <p class="text-[10px] font-bold text-[#1A2B4B] mt-0.5">ثقة مكتملة ومطابقة 100%</p>
                        </div>
                        <span class="text-[10px] font-black bg-emerald-500 text-white px-2 py-0.5 rounded-full">94%</span>
                    </div>

                    @if ($missingAddressWarning)
                        <div class="bg-amber-50 border-r-4 border-amber-500 rounded-xl p-3 flex items-start gap-2 animate-in fade-in duration-300">
                            <span class="material-symbols-outlined text-amber-600 text-sm mt-0.5">warning</span>
                            <div>
                                <h5 class="text-[10px] font-black text-amber-800">تنبيه: الوجه الخلفي غير متوفر</h5>
                                <p class="text-[9px] text-amber-700 mt-0.5">تعذر استخراج العنوان لأن الوجه الخلفي للبطاقة (Face 2) لم يتم تحميله.</p>
                            </div>
                        </div>
                    @endif

                    <!-- Suggestions List -->
                    <div class="space-y-2">
                        @foreach ($suggestions as $index => $s)
                            <div class="border rounded-xl p-3 transition-all flex items-start gap-2.5 relative overflow-hidden group
                                {{ $s['approved'] ? 'bg-emerald-50/20 border-emerald-200 shadow-sm' : 'bg-white border-slate-100 hover:border-slate-200' }}">
                                <div class="pt-0.5">
                                    <input type="checkbox" 
                                           wire:click="toggleSuggestion({{ $index }})" 
                                           {{ $s['approved'] ? 'checked' : '' }} 
                                           class="rounded border-slate-200 text-[#1A2B4B] focus:ring-0 w-3.5 h-3.5 cursor-pointer">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2 mb-1">
                                        <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest">
                                            @if($s['field'] === 'name') الاسم الكامل @elseif($s['field'] === 'cin') رقم البطاقة CIN @elseif($s['field'] === 'address') العنوان @elseif($s['field'] === 'birth_date') تاريخ الازدياد @elseif($s['field'] === 'nationality') الجنسية @elseif($s['field'] === 'expiration_date') انتهاء الصلاحية @elseif($s['field'] === 'phone') رقم الهاتف @elseif($s['field'] === 'email') البريد الإلكتروني @else {{ $s['field'] }} @endif
                                        </span>
                                        
                                        <!-- Interactive Badge color confidence levels -->
                                        <span class="text-[7px] font-black px-1.5 py-0.5 rounded-full flex items-center gap-0.5
                                            @if($s['confidence'] >= 90) bg-emerald-50 text-emerald-700 @elseif($s['confidence'] >= 70) bg-amber-50 text-amber-700 @else bg-rose-50 text-rose-700 @endif">
                                            <span class="w-1 h-1 rounded-full 
                                                @if($s['confidence'] >= 90) bg-emerald-500 @elseif($s['confidence'] >= 70) bg-amber-500 @else bg-rose-500 @endif"></span>
                                            {{ round($s['confidence']) }}%
                                        </span>
                                    </div>
                                    <p class="text-[11px] font-bold text-[#1A2B4B] truncate">{{ $s['value'] }}</p>

                                    <!-- Slim Custom Visual Progress Bar -->
                                    <div class="mt-1.5 w-full bg-slate-100 rounded-full h-0.5 overflow-hidden">
                                        <div class="h-full rounded-full 
                                            @if($s['confidence'] >= 90) bg-emerald-500 @elseif($s['confidence'] >= 70) bg-amber-500 @else bg-rose-500 @endif"
                                            style="width: {{ $s['confidence'] }}%"></div>
                                    </div>

                                    <div class="mt-2 flex items-center justify-between text-[7px] font-bold text-slate-400 uppercase tracking-widest">
                                        <span>المصدر: {{ strtoupper($s['source']) }}</span>
                                        <button type="button" 
                                                wire:click="toggleSuggestion({{ $index }})" 
                                                class="text-primary hover:underline flex items-center gap-0.5">
                                            @if($s['approved'])
                                                <span class="text-emerald-600 flex items-center gap-0.5">
                                                    <span class="material-symbols-outlined text-[9px]">check_circle</span>
                                                    معتمد
                                                </span>
                                            @else
                                                <span class="text-slate-500 flex items-center gap-0.5">
                                                    <span class="material-symbols-outlined text-[9px]">edit</span>
                                                    تدقيق ومطابقة
                                                </span>
                                            @endif
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="flex-1 flex flex-col items-center justify-center text-center py-12 text-slate-400 h-full">
                        <span class="material-symbols-outlined text-3xl mb-2 text-slate-300">verified</span>
                        <p class="text-xs font-bold">بانتظار تشغيل التحليل الضوئي...</p>
                        <p class="text-[8px] text-slate-400 mt-0.5">بمجرد التحميل والضغط على الزر، ستظهر هنا حقول المقارنة الفردية</p>
                    </div>
                @endif
            </div>
        </div>
        @endif

        <!-- ========================================================
             COLUMN 3: VALIDATED PROFILE & COMPLIANCE AUDIT (STICKY FORM)
             ======================================================== -->
        <div class="{{ $isManual ? 'lg:col-span-12' : 'lg:col-span-4' }} flex flex-col h-full overflow-hidden min-h-0 bg-white border border-slate-100 rounded-2xl shadow-sm">
            <!-- Form Wrapper wrapping entire layout cleanly -->
            <form wire:submit.prevent="save" class="flex flex-col h-full overflow-hidden min-h-0">
                <!-- Column Header -->
                <div class="flex-shrink-0 border-b border-slate-100 px-4 py-3 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#1A2B4B] text-base font-bold">person_add</span>
                        <h4 class="text-[11px] font-black text-[#1A2B4B] uppercase tracking-wider">
                            {{ $isManual ? 'تسجيل الموكل وتأكيد البيانات يدوياً' : 'الخطوة 3: التسجيل النهائي والمطابقة الأمنية' }}
                        </h4>
                    </div>
                    <span class="text-[8px] font-black bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded-full">CRM Ready</span>
                </div>

                <!-- Scrollable Body Content -->
                <div class="flex-1 overflow-y-auto p-4 space-y-4 min-h-0">
                    <!-- Duplicate Prevention Intelligence Panel -->
                    @if(!empty($duplicates))
                        <div class="p-3 bg-rose-50 border-r-4 border-rose-500 rounded-xl space-y-1 animate-in fade-in duration-300 shadow-sm">
                            <div class="flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-rose-600 text-xs font-bold">warning_amber</span>
                                <h5 class="text-[10px] font-black text-rose-800">تنبيه أمني: سجل مشابه مسجل سابقاً!</h5>
                            </div>
                            <div class="space-y-0.5">
                                @foreach($duplicates as $dup)
                                    <div class="text-[9px] text-rose-700 flex justify-between items-center gap-1.5">
                                        <span>• {{ $dup['reason'] }}</span>
                                        <a href="{{ route('clients.index', ['locale' => app()->getLocale()]) }}" class="font-bold underline hover:text-black">عرض الملف</a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="space-y-3">
                        @if ($documentType === 'cin')
                            <!-- Individual CIN Workflow Fields -->
                            <div>
                                <label class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1 block">الاسم الكامل للمواطن *</label>
                                <input type="text" 
                                       wire:model.live="name" 
                                       required 
                                       class="w-full bg-slate-50 border border-slate-100 rounded-xl px-3 py-2 text-xs font-bold focus:ring-1 focus:ring-[#1A2B4B]/10 transition-all outline-none" 
                                       placeholder="مثال: أمين بنسالم">
                            </div>

                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1 block">رقم البطاقة الوطنية (CIN) *</label>
                                    <input type="text" 
                                           wire:model.live="cin" 
                                           class="w-full bg-slate-50 border border-slate-100 rounded-xl px-3 py-2 text-xs font-bold focus:ring-1 focus:ring-[#1A2B4B]/10 outline-none transition-all" 
                                           placeholder="AB123456">
                                </div>
                                <div>
                                    <label class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1 block">تاريخ الازدياد</label>
                                    <input type="text" 
                                           wire:model.live="birth_date" 
                                           class="w-full bg-slate-50 border border-slate-100 rounded-xl px-3 py-2 text-xs font-bold focus:ring-1 focus:ring-[#1A2B4B]/10 outline-none transition-all" 
                                           placeholder="DD/MM/YYYY">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1 block">الجنسية</label>
                                    <input type="text" 
                                           wire:model="nationality" 
                                           class="w-full bg-slate-50 border border-slate-100 rounded-xl px-3 py-2 text-xs font-bold focus:ring-1 focus:ring-[#1A2B4B]/10 outline-none transition-all" 
                                           placeholder="Marocaine">
                                </div>
                                <div>
                                    <label class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1 block">نوع الملف</label>
                                    <select wire:model.live="documentType" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-2.5 py-2 text-xs font-bold outline-none">
                                        <option value="cin">شخص ذاتي (CIN)</option>
                                        <option value="company">شخص معنوي (شركة)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1 block">البريد الإلكتروني</label>
                                    <input type="email" wire:model="email" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-2.5 py-2 text-xs outline-none focus:ring-1 focus:ring-[#1A2B4B]/10 transition-all" placeholder="email@domain.com">
                                </div>
                                <div>
                                    <label class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1 block">رقم الهاتف *</label>
                                    <input type="text" wire:model.live="phone" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-2.5 py-2 text-xs outline-none focus:ring-1 focus:ring-[#1A2B4B]/10 transition-all" placeholder="+212 600...">
                                </div>
                            </div>

                            <div>
                                <label class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1 block">حالة الحساب</label>
                                <select wire:model="status" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-2.5 py-2 text-xs font-bold outline-none">
                                    <option value="active">نشط (Active)</option>
                                    <option value="pending">معلق (Pending)</option>
                                </select>
                            </div>

                            <div>
                                <label class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1 block">العنوان السكني الحالي (Face 2)</label>
                                <textarea wire:model="address" rows="2" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-3 py-2 text-xs outline-none" placeholder="الرجاء تصوير ظهر البطاقة للحصول على العنوان تلقائياً..."></textarea>
                            </div>
                        @endif

                        @if ($documentType === 'company')
                            <!-- Company Workflow Fields -->
                            <div>
                                <label class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1 block">الاسم القانوني للشركة *</label>
                                <input type="text" 
                                       wire:model.live="name" 
                                       required 
                                       class="w-full bg-slate-50 border border-slate-100 rounded-xl px-3 py-2 text-xs font-bold focus:ring-1 focus:ring-[#1A2B4B]/10 transition-all outline-none" 
                                       placeholder="مثال: شركة المحاماة المغربية ش.م.م">
                            </div>

                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1 block">رقم السجل التجاري (RC)</label>
                                    <input type="text" wire:model.live="rc" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-2.5 py-2 text-xs outline-none" placeholder="12345">
                                </div>
                                <div>
                                    <label class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1 block">التعريف الموحد للمقاولة (ICE)</label>
                                    <input type="text" wire:model.live="ice" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-2.5 py-2 text-xs outline-none" placeholder="15-digit ICE">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1 block">رقم الباتانط (Patent)</label>
                                    <input type="text" wire:model="patent" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-2.5 py-2 text-xs outline-none" placeholder="Patent">
                                </div>
                                <div>
                                    <label class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1 block">رقم الضمان الاجتماعي (CNSS)</label>
                                    <input type="text" wire:model="cnss_number" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-2.5 py-2 text-xs outline-none" placeholder="CNSS">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1 block">نوع الملف</label>
                                    <select wire:model.live="documentType" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-2.5 py-2 text-xs font-bold outline-none">
                                        <option value="cin">شخص ذاتي (CIN)</option>
                                        <option value="company">شخص معنوي (شركة)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1 block">حالة الحساب</label>
                                    <select wire:model="status" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-2.5 py-2 text-xs font-bold outline-none">
                                        <option value="active">نشط (Active)</option>
                                        <option value="pending">معلق (Pending)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1 block">البريد الإلكتروني المهني</label>
                                    <input type="email" wire:model="email" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-2.5 py-2 text-xs outline-none focus:ring-1 focus:ring-[#1A2B4B]/10 transition-all" placeholder="company@domain.com">
                                </div>
                                <div>
                                    <label class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1 block">الهاتف المهني *</label>
                                    <input type="text" wire:model.live="phone" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-2.5 py-2 text-xs outline-none focus:ring-1 focus:ring-[#1A2B4B]/10 transition-all" placeholder="+212 500...">
                                </div>
                            </div>

                            <!-- Legal Representative Flow -->
                            <div class="bg-slate-50 p-3 rounded-xl border border-slate-200 animate-in zoom-in-95 duration-200">
                                <label class="flex items-center gap-1.5 cursor-pointer mb-1.5">
                                    <input type="checkbox" wire:model.live="hasRepresentative" class="rounded text-[#1A2B4B] w-3.5 h-3.5">
                                    <span class="text-[10px] font-black text-[#1A2B4B]">تحديد ممثل قانوني للشركة</span>
                                </label>
                                @if ($hasRepresentative)
                                    <input type="text" wire:model="representativeName" class="w-full bg-white border border-slate-100 rounded-lg px-2.5 py-1.5 text-xs outline-none font-bold" placeholder="اسم الممثل القانوني">
                                @endif
                            </div>

                            <div>
                                <label class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1 block">المقر الاجتماعي للشركة</label>
                                <textarea wire:model="address" rows="2" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-3 py-2 text-xs outline-none" placeholder="المقر الاجتماعي للشركة..."></textarea>
                            </div>
                        @endif
                    </div>

                    <!-- Security & Compliance Audit Log Table (Density Optimized) -->
                    <div class="border border-slate-100 rounded-xl p-3 bg-slate-50/50 space-y-1.5">
                        <h5 class="text-[8px] font-black text-[#1A2B4B] uppercase tracking-wider flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-xs text-emerald-600">gavel</span>
                            سجل التدقيق والمطابقة الأمنية (Audit Ready)
                        </h5>
                        <div class="text-[8px] font-bold text-slate-400 space-y-1">
                            <div class="flex justify-between">
                                <span>المحامي المسؤول:</span>
                                <span class="text-slate-700">{{ auth()->user()->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>حالة العزل السحابي للشركة:</span>
                                <span class="text-emerald-600">مؤمن بالكامل (Tenant ID: {{ auth()->user()->tenant_id }})</span>
                            </div>
                            <div class="flex justify-between">
                                <span>توقيت فحص البصمة:</span>
                                <span class="text-slate-700">{{ now()->format('Y-m-d H:i:s') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sticky Actions Footer (Fixed Height, Density Optimized) -->
                <div class="flex-shrink-0 border-t border-slate-100 p-3 bg-slate-50 flex justify-end gap-2.5">
                    <button type="button" onclick="document.getElementById('addClientModal').classList.add('hidden')" class="px-4 py-2 text-[9px] font-black text-slate-400 uppercase tracking-widest hover:text-slate-600 transition-colors">
                        إلغاء
                    </button>
                    <button type="submit" class="px-6 py-2.5 bg-[#1A2B4B] text-white text-[9px] font-black rounded-lg shadow-md hover:bg-black transition-all flex items-center gap-1.5 uppercase tracking-widest">
                        <span class="material-symbols-outlined text-xs">save</span>
                        تأكيد وحفظ السجل
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Duplicate Client Modal -->
    <div x-data="{ open: @entangle('existingClientId') }" 
         x-show="open" 
         class="fixed inset-0 z-[300] bg-[#1A2B4B]/80 backdrop-blur-md flex flex-col items-center justify-center p-4" 
         x-cloak>
        <div class="bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl relative text-center">
            <span class="material-symbols-outlined text-rose-500 text-5xl mb-3">error</span>
            <h4 class="text-lg font-black text-[#1A2B4B] mb-2">عميل مسجل مسبقاً</h4>
            <p class="text-sm text-slate-500 mb-6">
                العميل <strong class="text-rose-600">{{ $existingClientName }}</strong> مسجل مسبقاً بنفس المعرف. 
                هل ترغب في تحديث بيانات العميل الموجود بالمعلومات الجديدة أم إلغاء التسجيل؟
            </p>
            <div class="flex gap-3 justify-center">
                <button type="button" wire:click="$set('existingClientId', null)" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm rounded-xl transition-all">إلغاء</button>
                <button type="button" wire:click="updateExistingClient" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-xl transition-all flex items-center justify-center gap-1.5">
                    <span class="material-symbols-outlined text-sm">update</span>
                    تحديث السجل الموجود
                </button>
            </div>
        </div>
    </div>
</div>
