@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto bg-slate-50/50 p-4 md:p-8">
    
    <!-- Header Section -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            @if($selectedClient)
                <div class="flex items-center gap-3 mb-2">
                    <a href="{{ route('documents.index', ['locale' => app()->getLocale()]) }}" class="w-8 h-8 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-400 hover:text-primary hover:border-primary transition-all shadow-sm">
                        <span class="material-symbols-outlined text-sm">arrow_back</span>
                    </a>
                    <span class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('documents.back_to_clients') }}</span>
                </div>
                <h1 class="text-2xl font-black text-[#1A2B4B] tracking-tight uppercase">{{ $selectedClient->name }} - {{ __('documents.title') }}</h1>
                <p class="text-slate-500 text-sm font-medium">{{ __('documents.client_subtitle') }}</p>
            @else
                <h1 class="text-2xl font-black text-[#1A2B4B] tracking-tight uppercase">{{ __('documents.title') }}</h1>
                <p class="text-slate-500 text-sm font-medium">{{ __('documents.explorer_subtitle') }}</p>
            @endif
        </div>
        <div class="mt-4 md:mt-0 flex items-center gap-3">
            <button onclick="document.getElementById('smart-upload-modal').showModal()" class="bg-[#00695C] text-white px-6 py-3 rounded-2xl font-bold text-sm shadow hover:bg-[#004D40] transition-colors flex items-center gap-2 tracking-widest uppercase">
                <span class="material-symbols-outlined">auto_awesome</span>
                الرفع الذكي المدعوم بالذكاء الاصطناعي
            </button>

            <!-- Smart Upload Modal -->
            <dialog id="smart-upload-modal" class="p-0 border-none rounded-2xl shadow-2xl backdrop:bg-slate-900/60 w-full max-w-2xl m-auto top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
                <div class="relative w-full bg-white rounded-2xl overflow-hidden flex flex-col">
                    <button onclick="document.getElementById('smart-upload-modal').close()" class="absolute top-4 left-4 z-10 w-8 h-8 flex items-center justify-center bg-slate-100 text-slate-500 rounded-full hover:bg-slate-200 transition-colors" dir="ltr">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                    <livewire:smart-document-upload />
                </div>
            </dialog>
        </div>
    </div>

    <!-- Search & Filter Card -->
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm mb-8">
        <form action="{{ route('documents.index', ['locale' => app()->getLocale()]) }}" method="GET" class="flex flex-col md:flex-row gap-4">
            @if($selectedClient)
                <input type="hidden" name="client_id" value="{{ $selectedClient->id }}">
            @endif
            
            <div class="flex-1 relative">
                <span class="absolute inset-y-0 start-4 flex items-center text-slate-400">
                    <span class="material-symbols-outlined">search</span>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" 
                       class="w-full ps-12 pe-4 py-3 bg-slate-50 border border-slate-100 rounded-2xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" 
                       placeholder="{{ $selectedClient ? __('documents.search_docs_placeholder') : __('documents.search_clients_placeholder') }}">
            </div>

            <button type="submit" class="bg-[#1A2B4B] text-white px-8 py-3 rounded-2xl font-bold text-sm hover:shadow-lg hover:shadow-primary/20 transition-all uppercase tracking-widest flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-sm">filter_alt</span>
                {{ __('documents.filter') }}
            </button>
        </form>
    </div>

    @if(isset($clients))
        <!-- Stage 1: Clients Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($clients as $client)
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm hover:border-primary/30 hover:shadow-xl transition-all group overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-14 h-14 rounded-2xl bg-slate-50 text-slate-400 flex items-center justify-center group-hover:bg-primary/10 group-hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-3xl">person</span>
                        </div>
                        <div class="flex flex-col">
                            <h3 class="text-base font-black text-[#1A2B4B] leading-tight">{{ $client->name }}</h3>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $client->email }}</span>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl mb-6">
                        <div class="flex flex-col">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('dashboard.menu.case_tracking') }}</span>
                            <span class="text-sm font-black text-[#1A2B4B]">{{ $client->cases_count }}</span>
                        </div>
                        <div class="w-px h-8 bg-slate-200"></div>
                        <div class="flex flex-col text-end">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('documents.title') }}</span>
                            <span class="text-sm font-black text-[#1A2B4B]">{{ $client->documents_count }}</span>
                        </div>
                    </div>

                    <a href="{{ route('documents.index', ['locale' => app()->getLocale(), 'client_id' => $client->id]) }}" 
                       class="w-full py-3 bg-slate-100 text-[#1A2B4B] rounded-xl font-bold text-xs hover:bg-primary hover:text-white transition-all flex items-center justify-center gap-2 uppercase tracking-widest">
                        {{ __('documents.view_documents') }}
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full py-20 text-center">
                <p class="text-slate-400 font-medium italic">{{ __('documents.search_empty') }}</p>
            </div>
            @endforelse
        </div>
        
        <div class="mt-8">
            {{ $clients->links() }}
        </div>

    @elseif(isset($documents))
        <!-- Stage 2: Documents Table -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-start">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-50">
                            <th class="px-6 py-4 text-start text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('documents.name') }}</th>
                            <th class="px-6 py-4 text-start text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('documents.related_case') }}</th>
                            <th class="px-6 py-4 text-start text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('documents.uploaded_by') }}</th>
                            <th class="px-6 py-4 text-start text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('documents.date') }}</th>
                            <th class="px-6 py-4 text-start text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('documents.size') }}</th>
                            <th class="px-6 py-4 text-end text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ __('documents.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($documents as $doc)
                        <tr class="hover:bg-slate-50/30 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400 group-hover:bg-primary/10 group-hover:text-primary transition-colors relative">
                                        @php
                                            $icon = match(true) {
                                                str_contains($doc->mime_type, 'pdf') => 'picture_as_pdf',
                                                str_contains($doc->mime_type, 'image') => 'image',
                                                str_contains($doc->mime_type, 'word') => 'description',
                                                default => 'draft'
                                            };
                                        @endphp
                                        <span class="material-symbols-outlined">{{ $icon }}</span>
                                        
                                        @if($doc->ai_processing_status === \App\Enums\DocumentAIStatus::Completed)
                                            <div class="absolute -top-1 -right-1 w-4 h-4 bg-emerald-500 rounded-full border-2 border-white flex items-center justify-center shadow-sm" title="تم تحليل الذكاء الاصطناعي">
                                                <span class="material-symbols-outlined text-[10px] text-white">auto_awesome</span>
                                            </div>
                                        @elseif($doc->ai_processing_status === \App\Enums\DocumentAIStatus::RequiresReview)
                                            <div class="absolute -top-1 -right-1 w-4 h-4 bg-amber-500 rounded-full border-2 border-white flex items-center justify-center shadow-sm animate-pulse" title="يتطلب مراجعة بشرية">
                                                <span class="material-symbols-outlined text-[10px] text-white">rule</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex flex-col gap-1">
                                        <span class="text-sm font-bold text-[#1A2B4B] group-hover:text-primary transition-colors">{{ $doc->name }}</span>
                                        <div class="flex items-center gap-2">
                                            <span class="text-[10px] text-slate-400 font-medium">{{ $doc->original_name }}</span>
                                            @if($doc->ai_confidence_score && $doc->ai_confidence_score < 0.7)
                                                <span class="px-1.5 py-0.5 rounded text-[8px] font-bold bg-red-50 text-red-600 border border-red-100" title="تحذير: دقة استخراج منخفضة">ثقة منخفضة</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($doc->case)
                                <a href="{{ route('cases.show', ['locale' => app()->getLocale(), 'case' => $doc->case->id]) }}" class="flex flex-col hover:opacity-80 transition-opacity">
                                    <span class="text-sm font-bold text-[#1A2B4B]">{{ $doc->case->title }}</span>
                                    <span class="text-[10px] text-slate-400 font-medium">#{{ $doc->case->case_number ?? $doc->case->id }}</span>
                                </a>
                                @else
                                <span class="text-slate-300 italic text-xs">{{ __('documents.unlinked') }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center text-[10px] font-bold text-blue-600 uppercase">
                                        {{ substr($doc->uploader->name ?? '?', 0, 2) }}
                                    </div>
                                    <span class="text-xs font-bold text-slate-600">{{ $doc->uploader->name ?? 'System' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-xs font-bold text-slate-600">{{ $doc->created_at->format('d M Y') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-[10px] font-black text-slate-400 bg-slate-100 px-2 py-1 rounded-md">{{ number_format($doc->size / 1024, 1) }} KB</span>
                            </td>
                            <td class="px-6 py-4 text-end">
                                <div class="flex items-center justify-end gap-2">
                                    @if(!$doc->isSigned())
                                        <button onclick="document.getElementById('sign-modal-{{ $doc->id }}').showModal()" 
                                                class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center hover:bg-amber-600 hover:text-white transition-all shadow-sm"
                                                title="{{ __('dashboard.menu.e_signature') }}">
                                            <span class="material-symbols-outlined text-[20px]">draw</span>
                                        </button>

                                        <!-- Mini Modal for Sign Request -->
                                        <dialog id="sign-modal-{{ $doc->id }}" class="border-none rounded-3xl p-8 w-full max-w-md shadow-2xl backdrop:bg-slate-900/50">
                                            <div class="text-start" dir="rtl">
                                                <div class="flex items-center justify-between mb-6">
                                                    <h3 class="text-xl font-black text-[#1A2B4B]">طلب توقيع جديد</h3>
                                                    <button onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600">
                                                        <span class="material-symbols-outlined">close</span>
                                                    </button>
                                                </div>
                                                
                                                <form action="{{ route('signature.request', ['locale' => app()->getLocale(), 'document' => $doc->id]) }}" method="POST" class="space-y-4">
                                                    @csrf
                                                    <div>
                                                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">اسم الموقع</label>
                                                        <input type="text" name="signer_name" value="{{ $doc->case->client->name ?? '' }}" required 
                                                               class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                                                    </div>
                                                    <div>
                                                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">البريد الإلكتروني</label>
                                                        <input type="email" name="signer_email" value="{{ $doc->case->client->email ?? '' }}" 
                                                               class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                                                    </div>
                                                    <div>
                                                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">طريقة التحقق</label>
                                                        <select name="verification_method" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                                                            <option value="email">البريد الإلكتروني</option>
                                                            <option value="otp_sms">رمز OTP عبر الهاتف</option>
                                                        </select>
                                                    </div>
                                                    <div class="pt-4 flex gap-3">
                                                        <button type="submit" class="flex-1 bg-[#1A2B4B] text-white py-3 rounded-xl font-bold text-sm hover:shadow-lg transition-all uppercase tracking-widest">
                                                            إرسال الطلب
                                                        </button>
                                                        <button type="button" onclick="this.closest('dialog').close()" class="flex-1 bg-slate-100 text-slate-600 py-3 rounded-xl font-bold text-sm hover:bg-slate-200 transition-all uppercase tracking-widest">
                                                            إلغاء
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </dialog>
                                    @endif

                                    <a href="{{ route('documents.show', ['locale' => app()->getLocale(), 'document' => $doc->id]) }}" 
                                       class="w-9 h-9 rounded-xl bg-blue-50 text-blue-400 flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all shadow-sm"
                                       title="{{ __('common.view') ?? 'View' }}">
                                        <span class="material-symbols-outlined text-[20px]">visibility</span>
                                    </a>
                                    <a href="{{ route('documents.download', ['locale' => app()->getLocale(), 'document' => $doc->id]) }}" 
                                       class="w-9 h-9 rounded-xl bg-slate-50 text-slate-400 flex items-center justify-center hover:bg-primary hover:text-white transition-all shadow-sm"
                                       title="{{ __('documents.download') }}">
                                        <span class="material-symbols-outlined text-[20px]">download</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-20 text-center">
                                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300">
                                    <span class="material-symbols-outlined text-4xl">folder_off</span>
                                </div>
                                <h3 class="text-slate-400 font-black uppercase tracking-widest text-sm">{{ __('documents.empty') }}</h3>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($documents->hasPages())
            <div class="px-6 py-4 border-t border-slate-50 bg-slate-50/30">
                {{ $documents->links() }}
            </div>
            @endif
        </div>
    @endif
</div>
@endsection
