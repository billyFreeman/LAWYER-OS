<?php

namespace App\Enums;

enum BriefingDeliveryStatus: string
{
    case Generated    = 'generated';
    case Pending      = 'pending';
    case Viewed       = 'viewed';
    case Emailed      = 'emailed';
    case WhatsAppSent = 'whatsapp_sent';
    case Failed       = 'failed';

    public function label(): string
    {
        return __("briefing.status.{$this->value}");
    }
}
