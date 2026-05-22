<?php

namespace App\Services\Briefing;

use App\Enums\BriefingPriority;
use App\Enums\HearingStatus;
use App\Models\DailyBriefing;
use Carbon\Carbon;

class BriefingRuleEngine
{
    /**
     * Evaluate procedural, financial, and productivity rules to generate alerts.
     */
    public function evaluate(array $data): array
    {
        $alerts = [];

        // 1. Procedural Rules
        $alerts = array_merge($alerts, $this->evaluateProceduralRules($data));

        // 2. Financial Rules
        $alerts = array_merge($alerts, $this->evaluateFinancialRules($data));

        // 3. Productivity & Operational Rules
        $alerts = array_merge($alerts, $this->evaluateOperationalRules($data));

        return $alerts;
    }

    protected function evaluateProceduralRules(array $data): array
    {
        $alerts = [];

        // Hearing tomorrow
        foreach ($data['hearings_tomorrow'] ?? [] as $hearing) {
            $alerts[] = [
                'priority'    => BriefingPriority::High->value,
                'category'    => 'procedural',
                'title'       => __('briefing.alerts.hearing_tomorrow_title'),
                'message'     => __('briefing.alerts.hearing_tomorrow_msg', ['case' => $hearing['case_title'], 'time' => $hearing['time']]),
                'action_url'  => route('hearings.show', ['locale' => app()->getLocale(), 'hearing' => $hearing['id']]),
                'source_type' => 'hearing',
                'source_id'   => $hearing['id'],
            ];
        }

        // Overdue actions (Calendar events overdue)
        foreach ($data['overdue_events'] ?? [] as $event) {
            $alerts[] = [
                'priority'    => BriefingPriority::Critical->value,
                'category'    => 'procedural',
                'title'       => __('briefing.alerts.overdue_action_title'),
                'message'     => __('briefing.alerts.overdue_action_msg', ['title' => $event['title']]),
                'action_url'  => route('calendar.index', ['locale' => app()->getLocale(), 'event' => $event['uuid']]),
                'source_type' => 'calendar_event',
                'source_id'   => $event['id'],
            ];
        }

        // Appeal deadline within 48h
        foreach ($data['urgent_deadlines'] ?? [] as $deadline) {
            if ($deadline['type'] === 'appeal') {
                $alerts[] = [
                    'priority'    => BriefingPriority::Critical->value,
                    'category'    => 'procedural',
                    'title'       => __('briefing.alerts.urgent_appeal_title'),
                    'message'     => __('briefing.alerts.urgent_appeal_msg', ['case' => $deadline['case_title']]),
                    'action_url'  => route('cases.show', ['locale' => app()->getLocale(), 'case' => $deadline['case_id']]),
                    'source_type' => 'deadline',
                ];
            }
        }

        // Pending signature request expiring today
        foreach ($data['signature_alerts'] ?? [] as $sig) {
            if ($sig['expires_soon']) {
                $alerts[] = [
                    'priority'    => BriefingPriority::High->value,
                    'category'    => 'operational',
                    'title'       => __('briefing.alerts.signature_expiring_title'),
                    'message'     => __('briefing.alerts.signature_expiring_msg', ['document' => $sig['document_name']]),
                    'action_url'  => route('documents.workspace', ['locale' => app()->getLocale()]),
                    'source_type' => 'signature',
                ];
            }
        }

        return $alerts;
    }

    protected function evaluateFinancialRules(array $data): array
    {
        $alerts = [];

        // Unpaid billing > 30 days
        if (($data['overdue_billing_count'] ?? 0) > 0) {
            $alerts[] = [
                'priority'    => BriefingPriority::High->value,
                'category'    => 'financial',
                'title'       => __('briefing.alerts.overdue_billing_title'),
                'message'     => __('briefing.alerts.overdue_billing_msg', ['count' => $data['overdue_billing_count']]),
                'action_url'  => route('invoices.index', ['locale' => app()->getLocale()]),
                'source_type' => 'billing',
            ];
        }

        // High recoverable expenses
        if (($data['unpaid_recoverables_amount'] ?? 0) > 5000) {
            $alerts[] = [
                'priority'    => BriefingPriority::Medium->value,
                'category'    => 'financial',
                'title'       => __('briefing.alerts.high_recoverables_title'),
                'message'     => __('briefing.alerts.high_recoverables_msg', ['amount' => number_format($data['unpaid_recoverables_amount'], 2)]),
                'action_url'  => route('financial.workspace', ['locale' => app()->getLocale()]),
                'source_type' => 'expense',
            ];
        }

        return $alerts;
    }

    protected function evaluateOperationalRules(array $data): array
    {
        $alerts = [];

        // Overdue tasks
        if (($data['overdue_tasks_count'] ?? 0) > 0) {
            $alerts[] = [
                'priority'    => BriefingPriority::High->value,
                'category'    => 'operational',
                'title'       => __('briefing.alerts.overdue_tasks_title'),
                'message'     => __('briefing.alerts.overdue_tasks_msg', ['count' => $data['overdue_tasks_count']]),
                'action_url'  => route('tasks.index', ['locale' => app()->getLocale()]),
                'source_type' => 'task',
            ];
        }

        // Case inactivity
        foreach ($data['inactive_cases'] ?? [] as $case) {
            $alerts[] = [
                'priority'    => BriefingPriority::Medium->value,
                'category'    => 'operational',
                'title'       => __('briefing.alerts.inactive_case_title'),
                'message'     => __('briefing.alerts.inactive_case_msg', ['case' => $case['title'], 'days' => $case['days']]),
                'action_url'  => route('cases.show', ['locale' => app()->getLocale(), 'case' => $case['id']]),
                'source_type' => 'case',
            ];
        }

        return $alerts;
    }
}
