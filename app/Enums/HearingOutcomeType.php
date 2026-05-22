<?php

namespace App\Enums;

enum HearingOutcomeType: string
{
    case Adjourned        = 'adjourned';
    case UnderDeliberation = 'under_deliberation';
    case JudgmentIssued    = 'judgment_issued';
    case ExpertiseOrdered  = 'expertise_ordered';
    case WitnessHearing    = 'witness_hearing';
    case Rejected          = 'rejected';
    case Accepted          = 'accepted';

    public function label(): string
    {
        return __("hearings.outcomes.{$this->value}");
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
