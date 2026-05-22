<div class="relative" x-data="{ open: @entangle('isOpen') }">
    {{-- Floating Trigger Button --}}
    <button @click="$wire.togglePanel()"
            class="fixed bottom-8 start-6 z-[60] group flex items-center gap-2 bg-gradient-to-br from-[#1A2B4B] to-[#0F1E38] text-white rounded-2xl shadow-2xl border border-white/10 px-4 py-3 transition-all duration-300 hover:shadow-indigo-500/20 hover:scale-105 md:static md:w-full md:rounded-xl md:mb-4"
            :class="open ? 'ring-2 ring-indigo-400/50' : ''">
        <span class="w-8 h-8 rounded-lg bg-indigo-500/20 border border-indigo-400/30 flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-indigo-300 text-[18px]" style="font-variation-settings: 'FILL' 1;">smart_toy</span>
        </span>
        <span class="text-xs font-black uppercase tracking-wider">اسأل حول هذه القضية</span>
        <span class="ms-auto material-symbols-outlined text-[16px] text-white/40 transition-transform duration-300"
              :class="open ? 'rotate-180' : ''">expand_more</span>
    </button>

    {{-- Chat Panel --}}
    <div x-show="open"
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-4"
         class="fixed bottom-0 start-0 end-0 md:static z-[55] md:z-auto">

        <div class="bg-white border border-slate-200 rounded-t-3xl md:rounded-2xl shadow-2xl md:shadow-sm overflow-hidden flex flex-col"
             style="height: 520px; max-height: 80vh;">

            {{-- Header --}}
            <div class="bg-gradient-to-r from-[#1A2B4B] to-[#0F1E38] px-5 py-4 flex items-center justify-between flex-shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-indigo-500/20 border border-indigo-400/30 flex items-center justify-center">
                        <span class="material-symbols-outlined text-indigo-300 text-[20px]" style="font-variation-settings: 'FILL' 1;">psychology</span>
                    </div>
                    <div>
                        <div class="text-white font-black text-sm">المستشار القانوني الذكي</div>
                        <div class="text-indigo-300/70 text-[10px] font-bold uppercase tracking-wider flex items-center gap-1">
                            <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            يعمل على بيانات هذا الملف
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button wire:click="clearChat" title="مسح المحادثة"
                            class="p-1.5 text-white/40 hover:text-white/80 transition-colors rounded-lg">
                        <span class="material-symbols-outlined text-[16px]">delete_sweep</span>
                    </button>
                    <button @click="open = false"
                            class="p-1.5 text-white/40 hover:text-white/80 transition-colors rounded-lg">
                        <span class="material-symbols-outlined text-[16px]">close</span>
                    </button>
                </div>
            </div>

            {{-- Messages --}}
            <div id="chat-messages-{{ $case->id }}"
                 class="flex-1 overflow-y-auto p-4 space-y-4 bg-slate-50/50"
                 x-init="$watch('$wire.messages', () => { setTimeout(() => { $el.scrollTop = $el.scrollHeight }, 50) })">

                @foreach($messages as $msg)
                <div @class([
                    'flex gap-3',
                    'flex-row-reverse' => $msg['role'] === 'user',
                ])>
                    {{-- Avatar --}}
                    <div @class([
                        'w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5',
                        'bg-indigo-100 text-indigo-600' => $msg['role'] === 'assistant',
                        'bg-[#1A2B4B] text-white' => $msg['role'] === 'user',
                    ])>
                        <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">
                            {{ $msg['role'] === 'assistant' ? 'smart_toy' : 'person' }}
                        </span>
                    </div>

                    {{-- Bubble --}}
                    <div @class([
                        'max-w-[80%] rounded-2xl px-4 py-3 text-xs leading-relaxed shadow-sm',
                        'bg-white border border-slate-100 text-slate-700' => $msg['role'] === 'assistant',
                        'bg-[#1A2B4B] text-white' => $msg['role'] === 'user',
                        'border-red-100 text-red-700 bg-red-50' => ($msg['error'] ?? false),
                    ])>
                        <div class="whitespace-pre-wrap font-medium leading-relaxed">{{ $msg['content'] }}</div>
                        <div @class([
                            'text-[10px] mt-1.5',
                            'text-slate-400' => $msg['role'] === 'assistant',
                            'text-white/50' => $msg['role'] === 'user',
                        ])>{{ $msg['time'] }}</div>
                    </div>
                </div>
                @endforeach

                {{-- Typing indicator --}}
                @if($isTyping)
                <div class="flex gap-3">
                    <div class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">smart_toy</span>
                    </div>
                    <div class="bg-white border border-slate-100 rounded-2xl px-4 py-3 shadow-sm flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-slate-300 animate-bounce"></span>
                        <span class="w-2 h-2 rounded-full bg-slate-300 animate-bounce [animation-delay:.15s]"></span>
                        <span class="w-2 h-2 rounded-full bg-slate-300 animate-bounce [animation-delay:.3s]"></span>
                    </div>
                </div>
                @endif
            </div>

            {{-- Suggested Questions --}}
            @if(count($messages) === 1)
            <div class="px-4 pb-2 flex flex-wrap gap-2 flex-shrink-0 bg-slate-50/50">
                @foreach(['ما هي آجال الاستئناف؟', 'ما الوثائق الناقصة؟', 'لخص الملف', 'ما أهم المخاطر القانونية؟'] as $q)
                <button wire:click="askSuggested('{{ $q }}')"
                        class="px-3 py-1.5 bg-white border border-slate-200 text-slate-600 hover:border-[#1A2B4B] hover:text-[#1A2B4B] rounded-xl text-[11px] font-bold transition-all duration-200 hover:shadow-sm">
                    {{ $q }}
                </button>
                @endforeach
            </div>
            @endif

            {{-- Input --}}
            <div class="border-t border-slate-100 p-4 bg-white flex-shrink-0">
                <div class="flex items-center gap-3">
                    <input wire:model="userMessage"
                           wire:keydown.enter="sendMessage"
                           :disabled="$wire.isTyping"
                           type="text"
                           placeholder="اكتب سؤالك القانوني..."
                           class="flex-1 bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-medium text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#1A2B4B] focus:ring-2 focus:ring-[#1A2B4B]/10 transition-all disabled:opacity-50">
                    <button wire:click="sendMessage"
                            :disabled="$wire.isTyping || !$wire.userMessage.trim()"
                            class="w-10 h-10 bg-[#1A2B4B] hover:bg-[#0F1E38] text-white rounded-xl flex items-center justify-center transition-all disabled:opacity-40 disabled:cursor-not-allowed active:scale-95 flex-shrink-0">
                        <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">send</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
