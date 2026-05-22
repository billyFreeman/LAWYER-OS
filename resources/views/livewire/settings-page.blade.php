<div class="py-10 px-6 max-w-6xl mx-auto" x-data="{ activeTab: 'firm' }">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-black text-[#1A2B4B] tracking-tight">إعدادات المنصة</h1>
            <p class="text-slate-500 text-xs mt-1">إدارة معلومات مكتب المحاماة الخاص بك، وتفضيلات الحساب، وإعدادات الذكاء الاصطناعي.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Navigation Menu -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-slate-100 p-3 space-y-1 shadow-sm sticky top-24">
                <button @click="activeTab = 'firm'"
                        :class="activeTab === 'firm' ? 'bg-[#1A2B4B] text-white' : 'text-slate-600 hover:bg-slate-50'"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-start text-xs font-bold transition-all duration-200">
                    <span class="material-symbols-outlined text-[18px]">domain</span>
                    معلومات المكتب المهني
                </button>
                <button @click="activeTab = 'account'"
                        :class="activeTab === 'account' ? 'bg-[#1A2B4B] text-white' : 'text-slate-600 hover:bg-slate-50'"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-start text-xs font-bold transition-all duration-200">
                    <span class="material-symbols-outlined text-[18px]">person</span>
                    الحساب الشخصي
                </button>
                <button @click="activeTab = 'password'"
                        :class="activeTab === 'password' ? 'bg-[#1A2B4B] text-white' : 'text-slate-600 hover:bg-slate-50'"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-start text-xs font-bold transition-all duration-200">
                    <span class="material-symbols-outlined text-[18px]">lock</span>
                    أمان الحساب وكلمة المرور
                </button>
                <button @click="activeTab = 'ai'"
                        :class="activeTab === 'ai' ? 'bg-[#1A2B4B] text-white' : 'text-slate-600 hover:bg-slate-50'"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-start text-xs font-bold transition-all duration-200">
                    <span class="material-symbols-outlined text-[18px]">smart_toy</span>
                    إعدادات الذكاء الاصطناعي
                </button>
            </div>
        </div>

        <!-- Settings Panes -->
        <div class="lg:col-span-3">

            {{-- 🏛️ 1. Firm Profile Settings --}}
            <div x-show="activeTab === 'firm'" class="space-y-6">
                <form wire:submit.prevent="updateFirmSettings" class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
                    <div class="border-b border-slate-100 pb-4 mb-6">
                        <h2 class="text-base font-black text-[#1A2B4B]">معلومات مكتب المحاماة</h2>
                        <p class="text-xs text-slate-400 mt-0.5">تفاصيل الهوية المهنية والعنوان الرسمي للمكتب للمستندات والتقارير.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-2">اسم الشهرة للمكتب</label>
                            <input type="text" wire:model="firmName" class="w-full px-4 py-3 text-xs font-semibold bg-slate-50 border border-slate-100 rounded-xl focus:bg-white focus:border-[#1A2B4B] focus:ring-1 focus:ring-[#1A2B4B] transition-all">
                            @error('firmName') <span class="text-red-500 text-[10px] block mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-2">الاسم القانوني الرسمي</label>
                            <input type="text" wire:model="legalName" class="w-full px-4 py-3 text-xs font-semibold bg-slate-50 border border-slate-100 rounded-xl focus:bg-white focus:border-[#1A2B4B] focus:ring-1 focus:ring-[#1A2B4B] transition-all">
                            @error('legalName') <span class="text-red-500 text-[10px] block mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-2">البريد الإلكتروني المهني</label>
                            <input type="email" wire:model="firmEmail" class="w-full px-4 py-3 text-xs font-semibold bg-slate-50 border border-slate-100 rounded-xl focus:bg-white focus:border-[#1A2B4B] focus:ring-1 focus:ring-[#1A2B4B] transition-all">
                            @error('firmEmail') <span class="text-red-500 text-[10px] block mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-2">رقم الهاتف الرسمي</label>
                            <input type="text" wire:model="firmPhone" class="w-full px-4 py-3 text-xs font-semibold bg-slate-50 border border-slate-100 rounded-xl focus:bg-white focus:border-[#1A2B4B] focus:ring-1 focus:ring-[#1A2B4B] transition-all">
                            @error('firmPhone') <span class="text-red-500 text-[10px] block mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-2">المدينة</label>
                            <input type="text" wire:model="firmCity" class="w-full px-4 py-3 text-xs font-semibold bg-slate-50 border border-slate-100 rounded-xl focus:bg-white focus:border-[#1A2B4B] focus:ring-1 focus:ring-[#1A2B4B] transition-all">
                            @error('firmCity') <span class="text-red-500 text-[10px] block mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-2">رقم قيد هيئة المحامين (Bar Number)</label>
                            <input type="text" wire:model="barNumber" class="w-full px-4 py-3 text-xs font-semibold bg-slate-50 border border-slate-100 rounded-xl focus:bg-white focus:border-[#1A2B4B] focus:ring-1 focus:ring-[#1A2B4B] transition-all">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-2">اللغة المفضلة للتقارير والوثائق</label>
                            <select wire:model="preferredLanguage" class="w-full px-4 py-3 text-xs font-semibold bg-slate-50 border border-slate-100 rounded-xl focus:bg-white focus:border-[#1A2B4B] focus:ring-1 focus:ring-[#1A2B4B] transition-all">
                                <option value="ar">العربية (RTL)</option>
                                <option value="fr">الفرنسية (LTR)</option>
                                <option value="en">الإنجليزية (LTR)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="px-6 py-3 bg-[#1A2B4B] text-white text-xs font-black rounded-xl hover:bg-[#0F1E38] shadow-sm hover:scale-105 active:scale-95 transition-all">
                            حفظ تغييرات المكتب
                        </button>
                    </div>
                </form>
            </div>

            {{-- 👤 2. Personal Account Settings --}}
            <div x-show="activeTab === 'account'" x-cloak class="space-y-6">
                <form wire:submit.prevent="updateAccountSettings" class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
                    <div class="border-b border-slate-100 pb-4 mb-6">
                        <h2 class="text-base font-black text-[#1A2B4B]">بيانات الحساب الشخصي</h2>
                        <p class="text-xs text-slate-400 mt-0.5">تحديث الاسم والبريد الإلكتروني لتسجيل الدخول والتنبيهات الشخصية.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-2">الاسم الشخصي والمهني كامل</label>
                            <input type="text" wire:model="userName" class="w-full px-4 py-3 text-xs font-semibold bg-slate-50 border border-slate-100 rounded-xl focus:bg-white focus:border-[#1A2B4B] focus:ring-1 focus:ring-[#1A2B4B] transition-all">
                            @error('userName') <span class="text-red-500 text-[10px] block mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-2">البريد الإلكتروني الشخصي</label>
                            <input type="email" wire:model="userEmail" class="w-full px-4 py-3 text-xs font-semibold bg-slate-50 border border-slate-100 rounded-xl focus:bg-white focus:border-[#1A2B4B] focus:ring-1 focus:ring-[#1A2B4B] transition-all">
                            @error('userEmail') <span class="text-red-500 text-[10px] block mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="px-6 py-3 bg-[#1A2B4B] text-white text-xs font-black rounded-xl hover:bg-[#0F1E38] shadow-sm hover:scale-105 active:scale-95 transition-all">
                            حفظ الملف الشخصي
                        </button>
                    </div>
                </form>
            </div>

            {{-- 🔑 3. Security / Credentials --}}
            <div x-show="activeTab === 'password'" x-cloak class="space-y-6">
                <form wire:submit.prevent="updatePassword" class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
                    <div class="border-b border-slate-100 pb-4 mb-6">
                        <h2 class="text-base font-black text-[#1A2B4B]">تغيير كلمة المرور</h2>
                        <p class="text-xs text-slate-400 mt-0.5">تحديث كلمة مرور الدخول الخاصة بك لحماية حسابك.</p>
                    </div>

                    <div class="space-y-6">
                        <div class="max-w-md">
                            <label class="block text-xs font-bold text-slate-500 mb-2">كلمة المرور الحالية</label>
                            <input type="password" wire:model="currentPassword" class="w-full px-4 py-3 text-xs font-semibold bg-slate-50 border border-slate-100 rounded-xl focus:bg-white focus:border-[#1A2B4B] focus:ring-1 focus:ring-[#1A2B4B] transition-all">
                            @error('currentPassword') <span class="text-red-500 text-[10px] block mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-2">كلمة المرور الجديدة</label>
                                <input type="password" wire:model="newPassword" class="w-full px-4 py-3 text-xs font-semibold bg-slate-50 border border-slate-100 rounded-xl focus:bg-white focus:border-[#1A2B4B] focus:ring-1 focus:ring-[#1A2B4B] transition-all">
                                @error('newPassword') <span class="text-red-500 text-[10px] block mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-2">تأكيد كلمة المرور الجديدة</label>
                                <input type="password" wire:model="newPasswordConfirmation" class="w-full px-4 py-3 text-xs font-semibold bg-slate-50 border border-slate-100 rounded-xl focus:bg-white focus:border-[#1A2B4B] focus:ring-1 focus:ring-[#1A2B4B] transition-all">
                                @error('newPasswordConfirmation') <span class="text-red-500 text-[10px] block mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white text-xs font-black rounded-xl hover:bg-indigo-700 shadow-sm hover:scale-105 active:scale-95 transition-all">
                            تحديث كلمة المرور
                        </button>
                    </div>
                </form>
            </div>

            {{-- 🤖 4. AI Provider Preferences --}}
            <div x-show="activeTab === 'ai'" x-cloak class="space-y-6">
                <form wire:submit.prevent="updateAiSettings" class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
                    <div class="border-b border-slate-100 pb-4 mb-6">
                        <h2 class="text-base font-black text-[#1A2B4B]">إعدادات محرك الذكاء الاصطناعي (AI engine)</h2>
                        <p class="text-xs text-slate-400 mt-0.5">تبديل محرك الذكاء الاصطناعي المستخدم لتسريع الاختبارات أو الاتصال بخدمة Gemini.</p>
                    </div>

                    <div class="space-y-6">
                        <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4 flex gap-3 text-start">
                            <span class="material-symbols-outlined text-indigo-600 text-2xl flex-shrink-0">info</span>
                            <div>
                                <h3 class="text-xs font-bold text-indigo-900 mb-1">دليل المطور للاختبار والتشغيل الذكي:</h3>
                                <p class="text-[11px] text-indigo-700 leading-relaxed font-medium">
                                    يمكنك التبديل بسهولة بين **Gemini AI الحقيقي** (يتطلب مفتاح API شغال) وبين **المحاكي المحلي الذكي (Fake Provider)** الذي يولد ردوداً ذكية فورية ومجانية بالكامل ومثالية لتجربة النظام واختبار كافة سيناريوهات توليد الوثائق دون استهلاك رصيدك أو مواجهة أخطاء 429.
                                </p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-black text-[#1A2B4B] mb-3">اختر مزود الخدمة الذكي:</label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <label class="relative flex flex-col p-4 bg-slate-50 border border-slate-200 rounded-2xl cursor-pointer hover:bg-slate-100/50 transition-all select-none">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="flex items-center gap-2">
                                            <span class="material-symbols-outlined text-indigo-600">auto_awesome</span>
                                            <span class="text-xs font-bold text-slate-800">مستشعر Google Gemini API</span>
                                        </div>
                                        <input type="radio" name="aiProvider" value="gemini" wire:model="aiProvider" class="w-4 h-4 text-indigo-600 focus:ring-indigo-500">
                                    </div>
                                    <p class="text-[10px] text-slate-400 leading-relaxed font-medium">استخدام الاتصال المباشر بخدمة Gemini الحقيقية لتوليد وصياغة وتحليل القضايا ومستندات المحاكم بناءً على مدخلات حية.</p>
                                </label>

                                <label class="relative flex flex-col p-4 bg-slate-50 border border-slate-200 rounded-2xl cursor-pointer hover:bg-slate-100/50 transition-all select-none">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="flex items-center gap-2">
                                            <span class="material-symbols-outlined text-emerald-600">dns</span>
                                            <span class="text-xs font-bold text-slate-800">المحاكي المحلي المجهز (Fake Provider)</span>
                                        </div>
                                        <input type="radio" name="aiProvider" value="fake" wire:model="aiProvider" class="w-4 h-4 text-emerald-600 focus:ring-emerald-500">
                                    </div>
                                    <p class="text-[10px] text-slate-400 leading-relaxed font-medium">توليد وصياغة فورية خالية من الأخطاء والقيود بنسبة 100%، تقوم بتحميل النماذج القضائية المغربية مسبقة التجهيز.</p>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="px-6 py-3 bg-[#1A2B4B] text-white text-xs font-black rounded-xl hover:bg-[#0F1E38] shadow-sm hover:scale-105 active:scale-95 transition-all">
                            حفظ وتفعيل التفضيلات
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
