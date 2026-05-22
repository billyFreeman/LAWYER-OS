<?php

namespace App\Livewire\Calendar;

use App\Services\Calendar\CourtDayService;
use Livewire\Component;

class CourtDayWidget extends Component
{
    public array $schedule    = [];
    public array $conflicts   = [];
    public int   $totalHearings = 0;
    public bool  $expanded    = true;

    public function mount(): void
    {
        $this->loadSchedule();
    }

    public function loadSchedule(): void
    {
        $tenantId = auth()->user()->tenant_id;

        if (!$tenantId) {
            $this->schedule = [];
            $this->totalHearings = 0;
            return;
        }

        $service = app(CourtDayService::class);
        $data = $service->getTodaySchedule((int)$tenantId);

        $this->schedule      = $data['cities'] ?? [];
        $this->conflicts     = $data['conflicts'] ?? [];
        $this->totalHearings = $data['total_hearings'] ?? 0;
    }

    public function toggleExpanded(): void
    {
        $this->expanded = !$this->expanded;
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.calendar.court-day-widget');
    }
}
