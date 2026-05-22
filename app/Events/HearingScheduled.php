<?php

namespace App\Events;

use App\Models\Hearing;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class HearingScheduled
{
    use Dispatchable, SerializesModels;

    public function __construct(public Hearing $hearing) {}
}
