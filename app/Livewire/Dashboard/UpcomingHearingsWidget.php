<?php

namespace App\Livewire\Dashboard;

use App\Models\Hearing;
use Livewire\Component;

class UpcomingHearingsWidget extends Component
{
    public function render()
    {
        $tenantId = auth()->user()->tenant_id;
        
        $todayHearings = Hearing::where('tenant_id', $tenantId)
            ->whereDate('hearing_date', now())
            ->whereIn('status', [\App\Enums\HearingStatus::Scheduled, \App\Enums\HearingStatus::Postponed])
            ->orderBy('hearing_date', 'asc')
            ->get();

        $upcomingHearings = Hearing::where('tenant_id', $tenantId)
            ->where('hearing_date', '>', now())
            ->where('status', \App\Enums\HearingStatus::Scheduled)
            ->orderBy('hearing_date', 'asc')
            ->limit(5)
            ->get();

        return view('livewire.dashboard.upcoming-hearings-widget', [
            'todayHearings' => $todayHearings,
            'upcomingHearings' => $upcomingHearings,
        ]);
    }
}
