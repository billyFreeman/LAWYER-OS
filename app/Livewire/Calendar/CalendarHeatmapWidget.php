<?php

namespace App\Livewire\Calendar;

use App\Services\Calendar\CalendarEventService;
use Livewire\Component;

class CalendarHeatmapWidget extends Component
{
    public array  $heatmap    = [];
    public string $monthLabel = '';
    public int    $maxCount   = 1;

    public function mount(): void
    {
        $tenantId = auth()->user()->tenant_id;
        $this->monthLabel = now()->translatedFormat('F Y');

        if (!$tenantId) {
            $this->heatmap = [];
            $this->maxCount = 1;
            return;
        }

        $service  = app(CalendarEventService::class);
        $this->heatmap    = $service->getMonthlyHeatmap((int)$tenantId);
        $this->maxCount   = max(1, max($this->heatmap ?: [0]));
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.calendar.calendar-heatmap-widget');
    }
}
