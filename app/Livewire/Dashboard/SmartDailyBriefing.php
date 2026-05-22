<?php

namespace App\Livewire\Dashboard;

use App\Models\DailyBriefing;
use App\Services\Briefing\SmartDailyBriefingService;
use Livewire\Component;

class SmartDailyBriefing extends Component
{
    public $briefing;
    public $isLoading = true;
    public $activeFilter = 'all'; // all, critical, high, medium

    public function mount(SmartDailyBriefingService $service)
    {
        $this->loadBriefing($service);
    }

    public function loadBriefing(SmartDailyBriefingService $service)
    {
        $this->briefing = $service->getForUser(auth()->user());
        $this->isLoading = false;
        
        // Mark as viewed if not already
        if (!$this->briefing->viewed_at) {
            $this->briefing->update(['viewed_at' => now()]);
        }
    }

    public function refreshBriefing(SmartDailyBriefingService $service)
    {
        $this->isLoading = true;
        $service->clearCache(auth()->user());
        $this->briefing = $service->generate(auth()->user());
        $this->isLoading = false;
        
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('briefing.messages.refreshed')
        ]);
    }

    public function setFilter($filter)
    {
        $this->activeFilter = $filter;
    }

    public function getFilteredAlertsProperty()
    {
        $alerts = $this->briefing->payload['alerts'] ?? [];
        
        if ($this->activeFilter === 'all') {
            return $alerts;
        }

        return collect($alerts)->where('priority', $this->activeFilter)->toArray();
    }

    public function render()
    {
        return view('livewire.dashboard.smart-daily-briefing');
    }
}
