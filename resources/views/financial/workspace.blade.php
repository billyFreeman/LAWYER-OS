@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto" style="padding: 2rem; background-color: #FBF8FC; min-height: 100vh;">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div style="margin-bottom: 2rem;">
            <h1 style="font-size: 32px; font-weight: 700; color: #1A2B4B; font-family: 'Manrope', sans-serif; margin-bottom: 0.5rem;">
                {{ __('financial.workspace.title') }}
            </h1>
            <p style="font-size: 16px; color: #44474E; font-family: 'Inter', sans-serif; max-width: 600px; line-height: 1.6;">
                {{ __('financial.workspace.subtitle') }}
            </p>
        </div>

        <!-- Bento Grid -->
        <div style="display: grid; grid-template-columns: repeat(12, 1fr); gap: 1.5rem; margin-bottom: 3rem;">

            <!-- Card 1: Invoices (Large — Navy) -->
            <a href="{{ route('invoices.index', ['locale' => app()->getLocale()]) }}"
               style="grid-column: span 8; background: #1A2B4B; border-radius: 16px; padding: 2.5rem; display: flex; flex-direction: column; justify-content: space-between; min-height: 320px; text-decoration: none; transition: all 0.35s; box-shadow: 0 4px 24px rgba(26,43,75,0.18);"
               onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 40px rgba(26,43,75,0.28)'"
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 24px rgba(26,43,75,0.18)'">
                <div>
                    <div style="width: 52px; height: 52px; background: rgba(255,255,255,0.12); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; margin-bottom: 2rem;">
                        <span class="material-symbols-outlined" style="font-size: 26px; font-variation-settings: 'FILL' 1;">receipt_long</span>
                    </div>
                    <h3 style="font-size: 28px; font-weight: 700; color: white; margin-bottom: 0.75rem; font-family: 'Manrope', sans-serif;">
                        {{ __('financial.workspace.invoices_title') }}
                    </h3>
                    <p style="font-size: 15px; color: rgba(255,255,255,0.72); line-height: 1.7; max-width: 480px;">
                        {{ __('financial.workspace.invoices_desc') }}
                    </p>
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 2rem;">
                    <span style="display: inline-flex; align-items: center; gap: 0.5rem; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.18); color: white; font-size: 13px; font-weight: 700; padding: 8px 18px; border-radius: 50px;">
                        {{ __('financial.workspace.invoices_cta') }}
                        <span class="material-symbols-outlined" style="font-size: 16px;">arrow_forward</span>
                    </span>
                </div>
            </a>

            <!-- Card 2: Outcomes (Amber/Gold) -->
            <a href="{{ route('financial.outcomes', ['locale' => app()->getLocale()]) }}"
               style="grid-column: span 4; background: #FED488; border-radius: 16px; padding: 2.5rem; display: flex; flex-direction: column; justify-content: space-between; min-height: 320px; text-decoration: none; transition: all 0.35s; box-shadow: 0 4px 16px rgba(254,212,136,0.25);"
               onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 32px rgba(120,90,26,0.22)'"
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 16px rgba(254,212,136,0.25)'">
                <div>
                    <div style="width: 52px; height: 52px; background: #785A1A; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; margin-bottom: 2rem;">
                        <span class="material-symbols-outlined" style="font-size: 26px; font-variation-settings: 'FILL' 1;">trending_down</span>
                    </div>
                    <h3 style="font-size: 26px; font-weight: 700; color: #785A1A; margin-bottom: 0.75rem; font-family: 'Manrope', sans-serif;">
                        {{ __('financial.workspace.outcomes_title') }}
                    </h3>
                    <p style="font-size: 14px; color: #785A1A; opacity: 0.82; line-height: 1.6; font-weight: 500;">
                        {{ __('financial.workspace.outcomes_desc') }}
                    </p>
                </div>
                <div style="display: flex; align-items: center; color: #785A1A; font-weight: 800; font-size: 13px; margin-top: 2rem;">
                    {{ __('financial.workspace.outcomes_cta') }}
                    <span class="material-symbols-outlined" style="margin-left: 6px; font-size: 16px;">arrow_forward</span>
                </div>
            </a>

            <!-- Card 3: Reports (White / Light) -->
            <a href="{{ route('financial.reports', ['locale' => app()->getLocale()]) }}"
               style="grid-column: span 12; background: white; border: 1px solid #E2E8F0; border-radius: 16px; padding: 2.5rem; display: flex; flex-direction: row; align-items: center; justify-content: space-between; min-height: 160px; text-decoration: none; transition: all 0.35s; box-shadow: 0 1px 4px rgba(0,0,0,0.04);"
               onmouseover="this.style.boxShadow='0 8px 28px rgba(0,0,0,0.07)'; this.style.transform='translateY(-2px)'"
               onmouseout="this.style.boxShadow='0 1px 4px rgba(0,0,0,0.04)'; this.style.transform='translateY(0)'">
                <div style="display: flex; align-items: center; gap: 2rem;">
                    <div style="width: 56px; height: 56px; background: #F1F5F9; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #1A2B4B; flex-shrink: 0;">
                        <span class="material-symbols-outlined" style="font-size: 28px; font-variation-settings: 'FILL' 1;">bar_chart_4_bars</span>
                    </div>
                    <div>
                        <h3 style="font-size: 22px; font-weight: 700; color: #1A2B4B; margin-bottom: 0.4rem; font-family: 'Manrope', sans-serif;">
                            {{ __('financial.workspace.reports_title') }}
                        </h3>
                        <p style="font-size: 14px; color: #64748B; line-height: 1.5; max-width: 560px;">
                            {{ __('financial.workspace.reports_desc') }}
                        </p>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem; color: #1A2B4B; font-weight: 800; font-size: 13px; flex-shrink: 0; margin-left: 2rem;">
                    {{ __('financial.workspace.reports_cta') }}
                    <span class="material-symbols-outlined" style="font-size: 18px;">arrow_forward</span>
                </div>
            </a>
        </div>

        <!-- KPI Summary Strip -->
        <section>
            <h3 style="font-size: 18px; font-weight: 700; color: #1A2B4B; font-family: 'Manrope', sans-serif; margin-bottom: 1.25rem;">
                {{ __('financial.workspace.overview_title') }}
            </h3>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem;">
                <!-- Total Invoiced -->
                <div style="background: white; border: 1px solid #E2E8F0; border-radius: 12px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem;">
                        <span style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.08em;">{{ __('financial.workspace.kpi_invoiced') }}</span>
                        <span class="material-symbols-outlined" style="color: #1A2B4B; font-size: 18px;">payments</span>
                    </div>
                    <div style="font-size: 26px; font-weight: 900; color: #1A2B4B; font-family: 'Manrope', sans-serif;">
                        {{ number_format($totalInvoiced, 2) }} <span style="font-size: 12px; font-weight: 600; color: #94A3B8;">MAD</span>
                    </div>
                    <div style="font-size: 12px; color: #64748B; margin-top: 0.4rem;">{{ __('financial.workspace.kpi_total_issued') }}</div>
                </div>

                <!-- Total Collected -->
                <div style="background: white; border: 1px solid #E2E8F0; border-radius: 12px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem;">
                        <span style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.08em;">{{ __('financial.workspace.kpi_collected') }}</span>
                        <span class="material-symbols-outlined" style="color: #2E7D32; font-size: 18px;">check_circle</span>
                    </div>
                    <div style="font-size: 26px; font-weight: 900; color: #2E7D32; font-family: 'Manrope', sans-serif;">
                        {{ number_format($totalCollected, 2) }} <span style="font-size: 12px; font-weight: 600; color: #94A3B8;">MAD</span>
                    </div>
                    <div style="font-size: 12px; color: #64748B; margin-top: 0.4rem;">{{ __('financial.workspace.kpi_total_paid') }}</div>
                </div>

                <!-- Outstanding -->
                <div style="background: white; border: 1px solid #E2E8F0; border-radius: 12px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem;">
                        <span style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.08em;">{{ __('financial.workspace.kpi_outstanding') }}</span>
                        <span class="material-symbols-outlined" style="color: #ED6C02; font-size: 18px;">hourglass_top</span>
                    </div>
                    <div style="font-size: 26px; font-weight: 900; color: #ED6C02; font-family: 'Manrope', sans-serif;">
                        {{ number_format($totalOutstanding, 2) }} <span style="font-size: 12px; font-weight: 600; color: #94A3B8;">MAD</span>
                    </div>
                    <div style="font-size: 12px; color: #64748B; margin-top: 0.4rem;">{{ __('financial.workspace.kpi_unpaid') }}</div>
                </div>
            </div>
        </section>
    </div>
</div>

<style>
    @media (max-width: 768px) {
        [style*="grid-template-columns: repeat(12"] {
            grid-template-columns: 1fr !important;
        }
        [style*="grid-column: span"] {
            grid-column: span 1 !important;
        }
        [style*="grid-template-columns: repeat(3"] {
            grid-template-columns: 1fr !important;
        }
        [style*="flex-direction: row; align-items: center; justify-content: space-between"] {
            flex-direction: column !important;
            align-items: flex-start !important;
        }
    }
</style>
@endsection
