<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden" dir="rtl">
    <!-- Header & Tabs -->
    <div class="border-b border-slate-200 bg-slate-50 px-6 py-4 flex flex-col sm:flex-row justify-between items-center gap-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-[#1A2B4B] rounded-lg flex items-center justify-center text-amber-400">
                <span class="material-symbols-outlined">analytics</span>
            </div>
            <div>
                <h2 class="text-lg font-bold text-slate-800">مركز عمليات الذكاء الاصطناعي</h2>
                <p class="text-xs text-slate-500">تتبع المهام، وسجلات التدقيق، وحالات الفشل</p>
            </div>
        </div>

        <div class="flex bg-white rounded-lg border border-slate-200 p-1 shadow-sm">
            <button wire:click="setTab('queue')" class="px-4 py-2 text-sm font-semibold rounded-md transition-colors {{ $currentTab === 'queue' ? 'bg-slate-100 text-[#1A2B4B] shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                قيد المعالجة
            </button>
            <button wire:click="setTab('audits')" class="px-4 py-2 text-sm font-semibold rounded-md transition-colors {{ $currentTab === 'audits' ? 'bg-slate-100 text-[#1A2B4B] shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                سجلات التدقيق
            </button>
            <button wire:click="setTab('failed')" class="px-4 py-2 text-sm font-semibold rounded-md transition-colors flex items-center gap-1 {{ $currentTab === 'failed' ? 'bg-red-50 text-red-700 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                الأخطاء
            </button>
        </div>
    </div>

    <!-- Content Area -->
    <div class="p-0">
        
        <!-- Queue Tab -->
        @if($currentTab === 'queue')
            <table class="w-full text-right">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs text-slate-500 uppercase tracking-wider font-bold">
                        <th class="px-6 py-3">المستند</th>
                        <th class="px-6 py-3 text-center">الحالة</th>
                        <th class="px-6 py-3 text-center">تاريخ الرفع</th>
                        <th class="px-6 py-3">إجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($queue as $doc)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-800 text-sm">{{ $doc->name }}</div>
                                <div class="text-xs text-slate-500 font-mono mt-1">{{ $doc->original_name }}</div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $doc->ai_processing_status->badgeClass() ?? 'bg-slate-100 text-slate-800' }}">
                                    {{ $doc->ai_processing_status->label() ?? $doc->ai_processing_status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center text-xs text-slate-500">
                                {{ $doc->created_at->diffForHumans() }}
                            </td>
                            <td class="px-6 py-4 text-left">
                                @if($doc->ai_processing_status->value === 'requires_review')
                                    <a href="{{ route('documents.ai.review', ['locale' => app()->getLocale(), 'document' => $doc->id]) }}" class="text-amber-600 hover:text-amber-800 text-sm font-bold flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[16px]">visibility</span>
                                        مراجعة
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-slate-400 text-sm">
                                لا توجد مستندات قيد المعالجة حالياً.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @if($queue->hasPages())
                <div class="px-6 py-4 border-t border-slate-200">
                    {{ $queue->links() }}
                </div>
            @endif
        @endif

        <!-- Audits Tab -->
        @if($currentTab === 'audits')
            <table class="w-full text-right">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs text-slate-500 uppercase tracking-wider font-bold">
                        <th class="px-6 py-3">المستند / العملية</th>
                        <th class="px-6 py-3 text-center">المستخدم</th>
                        <th class="px-6 py-3 text-center">القرار</th>
                        <th class="px-6 py-3 text-left">الوقت</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($audits as $audit)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-800 text-sm truncate max-w-xs">{{ $audit->document->name ?? 'مستند محذوف' }}</div>
                                <div class="text-xs text-slate-500 mt-1 uppercase">{{ str_replace('_', ' ', $audit->feature) }}</div>
                            </td>
                            <td class="px-6 py-4 text-center text-sm font-medium text-slate-700">
                                {{ $audit->user->name ?? 'نظام' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($audit->action_type === 'approved')
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-emerald-100 text-emerald-800">اعتماد تلقائي</span>
                                @elseif($audit->action_type === 'override')
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">تعديل واعتماد</span>
                                @else
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">رفض الاقتراح</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-left text-xs text-slate-500" dir="ltr">
                                {{ $audit->created_at->format('Y-m-d H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-slate-400 text-sm">
                                لم يتم تسجيل أي قرارات بعد.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @if($audits->hasPages())
                <div class="px-6 py-4 border-t border-slate-200">
                    {{ $audits->links() }}
                </div>
            @endif
        @endif

        <!-- Failed Tab -->
        @if($currentTab === 'failed')
            <table class="w-full text-right">
                <thead>
                    <tr class="bg-red-50 border-b border-red-100 text-xs text-red-800 uppercase tracking-wider font-bold">
                        <th class="px-6 py-3">المستند</th>
                        <th class="px-6 py-3">رسالة الخطأ</th>
                        <th class="px-6 py-3 text-center">تاريخ الفشل</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-red-50">
                    @forelse($failed as $doc)
                        <tr class="hover:bg-red-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-800 text-sm truncate max-w-[200px]">{{ $doc->name }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs text-red-600 bg-red-50 border border-red-100 rounded p-2 max-w-sm overflow-hidden break-words">
                                    {{ $doc->ai_error_message ?? 'خطأ غير معروف.' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center text-xs text-slate-500" dir="ltr">
                                {{ $doc->ai_failed_at ? $doc->ai_failed_at->format('Y-m-d H:i') : 'N/A' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-10 text-center text-slate-400 text-sm">
                                لا توجد مهام فاشلة.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @if($failed->hasPages())
                <div class="px-6 py-4 border-t border-slate-200">
                    {{ $failed->links() }}
                </div>
            @endif
        @endif

    </div>
</div>
