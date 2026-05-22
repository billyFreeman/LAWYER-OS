@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto" style="padding: 2rem; background-color: #FBF8FC; min-height: 100vh;">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div style="margin-bottom: 2rem;">
            <h1 style="font-size: 32px; font-weight: 700; color: #1A2B4B; font-family: 'Manrope', sans-serif; margin-bottom: 0.5rem;">{{ __('documents.workspace.title') }}</h1>
            <p style="font-size: 16px; color: #44474E; font-family: 'Inter', sans-serif; max-width: 600px; line-height: 1.6;">
                {{ __('documents.workspace.subtitle') }}
            </p>
        </div>

        <!-- Bento Grid Navigation (using CSS Grid inline) -->
        <div style="display: grid; grid-template-columns: repeat(12, 1fr); gap: 1.5rem; margin-bottom: 3rem;">
            
            <!-- Feature 1: Gestion des Documents (Large White) -->
            <a href="{{ route('documents.index', ['locale' => app()->getLocale()]) }}" 
               style="grid-column: span 8; background: white; border: 1px solid #E2E8F0; border-radius: 12px; padding: 2rem; display: flex; flex-direction: column; justify-content: space-between; min-height: 280px; text-decoration: none; transition: all 0.3s;"
               onmouseover="this.style.boxShadow='0 8px 24px rgba(0,0,0,0.05)'"
               onmouseout="this.style.boxShadow='none'">
                <div>
                    <div style="width: 48px; height: 48px; background: #E9EDF5; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #1A2B4B; margin-bottom: 2rem;">
                        <span class="material-symbols-outlined">inventory_2</span>
                    </div>
                    <h3 style="font-size: 24px; font-weight: 600; color: #1A2B4B; margin-bottom: 0.75rem; font-family: 'Manrope', sans-serif;">{{ __('documents.workspace.library_title') }}</h3>
                    <p style="font-size: 14px; color: #44474E; line-height: 1.6; max-width: 400px;">{{ __('documents.workspace.library_desc') }}</p>
                </div>
                <div style="display: flex; align-items: center; color: #1A2B4B; font-weight: 700; font-size: 14px;">
                    {{ __('documents.workspace.library_cta') }} 
                    <span class="material-symbols-outlined" style="margin-left: 8px; font-size: 18px;">arrow_forward</span>
                </div>
            </a>

            <!-- Feature 2: Coffre-fort (Dark Navy) -->
            <a href="{{ route('documents.vault', ['locale' => app()->getLocale()]) }}" style="grid-column: span 4; background: #1A2B4B; border-radius: 12px; padding: 2rem; display: flex; flex-direction: column; justify-content: space-between; min-height: 280px; color: white; text-decoration: none;" class="group hover:opacity-95 transition-all duration-200">
                <div>
                    <div style="width: 48px; height: 48px; background: rgba(255,255,255,0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; margin-bottom: 2rem;">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">enhanced_encryption</span>
                    </div>
                    <h3 style="font-size: 24px; font-weight: 600; margin-bottom: 0.75rem; font-family: 'Manrope', sans-serif;">{{ __('documents.workspace.vault_title') }}</h3>
                    <p style="font-size: 14px; opacity: 0.8; line-height: 1.6;">{{ __('documents.workspace.vault_desc') }}</p>
                </div>
                <div style="background: rgba(255,255,255,0.05); padding: 1.25rem; border-radius: 10px; margin-top: 1.5rem;">
                    <div style="display: flex; justify-content: space-between; font-size: 11px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">
                        <span style="opacity: 0.6;">{{ __('documents.workspace.vault_usage') }}</span>
                        <span>42%</span>
                    </div>
                    <div style="width: 100%; background: rgba(255,255,255,0.1); height: 6px; border-radius: 3px; overflow: hidden;">
                        <div style="background: white; height: 100%; width: 42%; border-radius: 3px;"></div>
                    </div>
                </div>
            </a>

            <!-- Feature 3: IA Génération (Yellow) -->
            <a href="{{ route('documents.generate', ['locale' => app()->getLocale()]) }}" 
               style="grid-column: span 4; background: #FED488; border-radius: 12px; padding: 2rem; display: flex; flex-direction: column; justify-content: space-between; min-height: 260px; text-decoration: none;">
                <div>
                    <div style="width: 48px; height: 48px; background: #785A1A; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; margin-bottom: 2rem;">
                        <span class="material-symbols-outlined">auto_fix_high</span>
                    </div>
                    <h3 style="font-size: 24px; font-weight: 600; color: #785A1A; margin-bottom: 0.75rem; font-family: 'Manrope', sans-serif;">{{ __('documents.workspace.generate_title') }}</h3>
                    <p style="font-size: 14px; color: #785A1A; opacity: 0.8; line-height: 1.5; font-weight: 500;">{{ __('documents.workspace.generate_desc') }}</p>
                </div>
            </a>

            <!-- Feature 4: Bibliothèque (White) -->
            <a href="{{ route('templates.index', ['locale' => app()->getLocale()]) }}" 
               style="grid-column: span 4; background: white; border: 1px solid #E2E8F0; border-radius: 12px; padding: 2rem; display: flex; flex-direction: column; justify-content: space-between; min-height: 260px; text-decoration: none;">
                <div>
                    <div style="width: 48px; height: 48px; background: #F1F5F9; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #1A2B4B; margin-bottom: 2rem;">
                        <span class="material-symbols-outlined">library_books</span>
                    </div>
                    <h3 style="font-size: 24px; font-weight: 600; color: #1A2B4B; margin-bottom: 0.75rem; font-family: 'Manrope', sans-serif;">{{ __('documents.workspace.templates_title') }}</h3>
                    <p style="font-size: 14px; color: #44474E; line-height: 1.5;">{{ __('documents.workspace.templates_desc') }}</p>
                </div>
            </a>

            <!-- Feature 5: Signature (White) -->
            <a href="{{ route('documents.index', ['locale' => app()->getLocale()]) }}" 
               style="grid-column: span 4; background: white; border: 1px solid #E2E8F0; border-radius: 12px; padding: 2rem; display: flex; flex-direction: column; justify-content: space-between; min-height: 260px; text-decoration: none; transition: all 0.3s;"
               onmouseover="this.style.boxShadow='0 8px 24px rgba(0,0,0,0.05)'"
               onmouseout="this.style.boxShadow='none'">
                <div>
                    <div style="width: 48px; height: 48px; background: #F1F5F9; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #1A2B4B; margin-bottom: 2rem;">
                        <span class="material-symbols-outlined">draw</span>
                    </div>
                    <h3 style="font-size: 24px; font-weight: 600; color: #1A2B4B; margin-bottom: 0.75rem; font-family: 'Manrope', sans-serif;">{{ __('documents.workspace.signatures_title') }}</h3>
                </div>
            </a>

            <!-- Feature 6: AI Activity Center (Teal/Green) -->
            <a href="{{ route('documents.ai.activity', ['locale' => app()->getLocale()]) }}" 
               style="grid-column: span 4; background: #E0F2F1; border-radius: 12px; padding: 2rem; display: flex; flex-direction: column; justify-content: space-between; min-height: 260px; text-decoration: none; transition: all 0.3s;"
               onmouseover="this.style.boxShadow='0 8px 24px rgba(0,0,0,0.05)'"
               onmouseout="this.style.boxShadow='none'">
                <div>
                    <div style="width: 48px; height: 48px; background: #00695C; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; margin-bottom: 2rem;">
                        <span class="material-symbols-outlined">analytics</span>
                    </div>
                    <h3 style="font-size: 24px; font-weight: 600; color: #00695C; margin-bottom: 0.75rem; font-family: 'Manrope', sans-serif;">مركز الذكاء الاصطناعي</h3>
                    <p style="font-size: 14px; color: #004D40; line-height: 1.5; font-weight: 500;">تتبع السجلات وتدقيق المهام التلقائية.</p>
                </div>
            </a>
        </div>

        <!-- Recent Documents Section -->
        <section style="margin-top: 4rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h3 style="font-size: 24px; font-weight: 600; color: #1A2B4B; font-family: 'Manrope', sans-serif;">{{ __('documents.workspace.recent_docs') }}</h3>
                <a href="{{ route('documents.index', ['locale' => app()->getLocale()]) }}" style="font-size: 12px; font-weight: 700; color: #1A2B4B; text-transform: uppercase; text-decoration: none; letter-spacing: 0.05em;">{{ __('documents.workspace.view_all') }}</a>
            </div>
            
            <div style="background: white; border: 1px solid #E2E8F0; border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background: #F8FAFC; border-bottom: 1px solid #E2E8F0;">
                            <th style="padding: 1.25rem 2rem; font-size: 10px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.1em;">{{ __('documents.workspace.table.name') }}</th>
                            <th style="padding: 1.25rem 2rem; font-size: 10px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.1em;">{{ __('documents.workspace.table.client') }}</th>
                            <th style="padding: 1.25rem 2rem; font-size: 10px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.1em;">{{ __('documents.workspace.table.modified') }}</th>
                            <th style="padding: 1.25rem 2rem; font-size: 10px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.1em; text-align: center;">{{ __('documents.workspace.table.status') }}</th>
                            <th style="padding: 1.25rem 2rem; font-size: 10px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.1em; text-align: right;">{{ __('documents.workspace.table.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentDocuments as $doc)
                        <tr style="border-bottom: 1px solid rgba(226, 232, 240, 0.6);">
                            <td style="padding: 1.25rem 2rem;">
                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                    @php
                                        $icon = match(true) {
                                            str_contains($doc->mime_type, 'pdf') => 'picture_as_pdf',
                                            str_contains($doc->mime_type, 'image') => 'image',
                                            str_contains($doc->mime_type, 'word') => 'description',
                                            default => 'draft'
                                        };
                                        $iconColor = str_contains($doc->mime_type, 'pdf') ? '#D32F2F' : '#1A2B4B';
                                    @endphp
                                    <span class="material-symbols-outlined" style="color: {{ $iconColor }}; font-size: 20px;">{{ $icon }}</span>
                                    <span style="font-size: 14px; font-weight: 600; color: #1A2B4B;">{{ $doc->name }}</span>
                                </div>
                            </td>
                            <td style="padding: 1.25rem 2rem;">
                                <span style="font-size: 14px; color: #64748B;">{{ $doc->case->client->name ?? 'N/A' }}</span>
                            </td>
                            <td style="padding: 1.25rem 2rem; font-size: 14px; color: #64748B;">{{ $doc->created_at->diffForHumans() }}</td>
                            <td style="padding: 1.25rem 2rem; text-align: center;">
                                @if($doc->isSigned())
                                    <span style="padding: 2px 8px; background: rgba(46, 125, 50, 0.1); color: #2E7D32; font-size: 10px; font-weight: 700; border-radius: 4px; text-transform: uppercase; letter-spacing: 0.05em;">
                                        تم التوقيع
                                    </span>
                                @else
                                    <span style="padding: 2px 8px; background: rgba(237, 108, 2, 0.1); color: #ED6C02; font-size: 10px; font-weight: 700; border-radius: 4px; text-transform: uppercase; letter-spacing: 0.05em;">
                                        {{ __('documents.workspace.status.uploaded') }}
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 1.25rem 2rem; text-align: right;">
                                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 0.5rem;">
                                    @if(!$doc->isSigned())
                                        <button onclick="document.getElementById('sign-modal-{{ $doc->id }}').showModal()" style="padding: 4px 12px; background: #1A2B4B; color: white; border-radius: 6px; font-size: 11px; font-weight: 700; border: none; cursor: pointer;">
                                            {{ __('documents.workspace.signatures_title') }}
                                        </button>
                                        
                                        <!-- Mini Modal for Sign Request -->
                                        <dialog id="sign-modal-{{ $doc->id }}" style="border: none; border-radius: 12px; padding: 2rem; width: 400px; box-shadow: 0 10px 40px rgba(0,0,0,0.2);">
                                            <div style="direction: rtl;">
                                                <h3 style="margin-bottom: 1rem; font-weight: 700;">طلب توقيع جديد</h3>
                                                <form action="{{ route('signature.request', ['locale' => app()->getLocale(), 'document' => $doc->id]) }}" method="POST">
                                                    @csrf
                                                    <div style="margin-bottom: 1rem;">
                                                        <label style="display: block; font-size: 12px; color: #666; margin-bottom: 0.5rem;">اسم الموقع</label>
                                                        <input type="text" name="signer_name" value="{{ $doc->case->client->name ?? '' }}" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
                                                    </div>
                                                    <div style="margin-bottom: 1rem;">
                                                        <label style="display: block; font-size: 12px; color: #666; margin-bottom: 0.5rem;">البريد الإلكتروني</label>
                                                        <input type="email" name="signer_email" value="{{ $doc->case->client->email ?? '' }}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
                                                    </div>
                                                    <div style="margin-bottom: 1rem;">
                                                        <label style="display: block; font-size: 12px; color: #666; margin-bottom: 0.5rem;">طريقة التحقق</label>
                                                        <select name="verification_method" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
                                                            <option value="email">البريد الإلكتروني</option>
                                                            <option value="otp_sms">رمز OTP عبر الهاتف</option>
                                                        </select>
                                                    </div>
                                                    <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                                                        <button type="submit" style="flex: 1; padding: 10px; background: #1A2B4B; color: white; border: none; border-radius: 6px; font-weight: 700;">إرسال الطلب</button>
                                                        <button type="button" onclick="this.closest('dialog').close()" style="flex: 1; padding: 10px; background: #eee; color: #666; border: none; border-radius: 6px; font-weight: 700;">إلغاء</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </dialog>
                                    @endif
                                    <span class="material-symbols-outlined" style="color: #64748B; cursor: pointer;">more_vert</span>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="padding: 4rem; text-align: center; color: #94A3B8; font-style: italic; font-size: 14px;">
                                {{ __('documents.empty') }}
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<style>
    @media (max-width: 768px) {
        [style*="grid-template-columns"] {
            grid-template-columns: 1fr !important;
        }
        [style*="grid-column: span"] {
            grid-column: span 1 !important;
        }
    }
</style>
@endsection
