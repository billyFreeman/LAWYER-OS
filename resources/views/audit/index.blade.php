@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8" dir="rtl">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 flex items-center gap-3">
                <span class="material-symbols-outlined text-primary text-4xl">history_edu</span>
                سجل الرقابة القانونية
            </h1>
            <p class="text-slate-500 mt-2">تتبع جميع التعديلات والعمليات الحساسة داخل النظام لضمان النزاهة القانونية.</p>
        </div>
        
        <div class="flex gap-4">
            <div class="relative">
                <input type="text" placeholder="بحث في السجلات..." class="pr-10 pl-4 py-2 border rounded-xl outline-none focus:ring-2 focus:ring-primary/20">
                <span class="material-symbols-outlined absolute right-3 top-2.5 text-slate-400">search</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-soft border border-slate-200 overflow-hidden">
        <table class="w-full text-right">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4 text-sm font-bold text-slate-600">التاريخ والوقت</th>
                    <th class="px-6 py-4 text-sm font-bold text-slate-600">المستخدم</th>
                    <th class="px-6 py-4 text-sm font-bold text-slate-600">الإجراء</th>
                    <th class="px-6 py-4 text-sm font-bold text-slate-600">العنصر</th>
                    <th class="px-6 py-4 text-sm font-bold text-slate-600">IP</th>
                    <th class="px-6 py-4 text-sm font-bold text-slate-600">التفاصيل</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($logs as $log)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-slate-900">{{ $log->created_at->format('Y-m-d') }}</div>
                        <div class="text-xs text-slate-500">{{ $log->created_at->format('H:i:s') }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-primary/10 rounded-full flex items-center justify-center text-primary font-bold text-xs">
                                {{ substr($log->user->name ?? 'S', 0, 1) }}
                            </div>
                            <span class="text-sm font-medium">{{ $log->user->name ?? 'النظام' }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $colors = [
                                'document_generated' => 'bg-green-100 text-green-700',
                                'document_downloaded' => 'bg-blue-100 text-blue-700',
                                'template_edited' => 'bg-amber-100 text-amber-700',
                                'template_deleted' => 'bg-red-100 text-red-700',
                            ];
                            $color = $colors[$log->action] ?? 'bg-slate-100 text-slate-700';
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $color }}">
                            {{ $log->action }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-xs text-slate-600 font-mono">{{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}</span>
                    </td>
                    <td class="px-6 py-4 text-xs text-slate-400 font-mono">
                        {{ $log->ip_address }}
                    </td>
                    <td class="px-6 py-4">
                        <button class="text-primary hover:underline text-sm font-bold">عرض</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
