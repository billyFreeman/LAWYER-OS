<?php

namespace App\Enums;

enum CalendarEventType: string
{
    case Hearing   = 'hearing';
    case CaseEvent = 'case_event';
    case Task      = 'task';
    case Meeting   = 'meeting';
    case Billing   = 'billing';
    case Signature = 'signature';
    case Reminder  = 'reminder';
    case Deadline  = 'deadline';

    public function label(): string
    {
        return __("calendar.types.{$this->value}");
    }

    public function color(): string
    {
        return match($this) {
            self::Hearing   => '#1A2B4B',   // Navy — court hearings
            self::CaseEvent => '#6366F1',   // Indigo — case timeline
            self::Task      => '#F59E0B',   // Amber — tasks
            self::Meeting   => '#10B981',   // Emerald — client meetings
            self::Billing   => '#EF4444',   // Red — billing/finance
            self::Signature => '#8B5CF6',   // Violet — signatures
            self::Reminder  => '#64748B',   // Slate — reminders
            self::Deadline  => '#DC2626',   // Deep Red — procedural deadlines
        };
    }

    public function backgroundColor(): string
    {
        return match($this) {
            self::Hearing   => '#EFF6FF',
            self::CaseEvent => '#EEF2FF',
            self::Task      => '#FFFBEB',
            self::Meeting   => '#ECFDF5',
            self::Billing   => '#FEF2F2',
            self::Signature => '#F5F3FF',
            self::Reminder  => '#F8FAFC',
            self::Deadline  => '#FFF1F2',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::Hearing   => 'gavel',
            self::CaseEvent => 'timeline',
            self::Task      => 'assignment',
            self::Meeting   => 'people',
            self::Billing   => 'receipt_long',
            self::Signature => 'edit_document',
            self::Reminder  => 'notifications',
            self::Deadline  => 'alarm',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
