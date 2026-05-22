<?php

return [
    'greeting' => 'Good Morning, :name',
    'actions' => [
        'refresh' => 'Refresh Briefing',
        'view_all' => 'View All',
    ],
    'sections' => [
        'urgent_alerts' => 'Operational Priority Alerts',
        'today_schedule' => 'Today\'s Litigation Timeline',
        'financial' => 'Financial Snapshot',
        'tasks' => 'Pending Tasks',
        'signatures' => 'Pending Signatures',
    ],
    'stats' => [
        'hearings' => 'Hearings Today',
        'tasks' => 'Open Tasks',
    ],
    'priority' => [
        'low' => 'Low Priority',
        'medium' => 'Normal Priority',
        'high' => 'High Priority',
        'critical' => 'Critical Priority',
    ],
    'filters' => [
        'all' => 'All Alerts',
        'critical' => 'Critical',
        'high' => 'High',
        'medium' => 'Normal',
    ],
    'financial' => [
        'monthly_revenue' => 'Monthly Revenue',
        'recoverables' => 'Unpaid Recoverables',
    ],
    'alerts' => [
        'hearing_tomorrow_title' => 'Upcoming Hearing',
        'hearing_tomorrow_msg' => 'Hearing scheduled tomorrow for case ":case" at :time.',
        'overdue_action_title' => 'Overdue Calendar Action',
        'overdue_action_msg' => 'Procedural action ":title" is overdue.',
        'urgent_appeal_title' => 'URGENT: Appeal Deadline',
        'urgent_appeal_msg' => 'Appeal deadline for case ":case" is within 48 hours.',
        'signature_expiring_title' => 'Signature Expiring',
        'signature_expiring_msg' => 'Signature request for ":document" expires today.',
        'overdue_billing_title' => 'Overdue Invoices',
        'overdue_billing_msg' => ':count invoices are overdue for payment.',
        'high_recoverables_title' => 'High Recoverable Balance',
        'high_recoverables_msg' => 'Unpaid recoverable expenses have reached :amount DH.',
        'overdue_tasks_title' => 'Overdue Tasks',
        'overdue_tasks_msg' => 'You have :count tasks past their due date.',
        'inactive_case_title' => 'Inactive Case Alert',
        'inactive_case_msg' => 'Case ":case" has had no activity for :days days.',
        'expires_soon' => 'Expires Soon',
    ],
    'messages' => [
        'refreshed' => 'Daily briefing updated successfully.',
        'no_alerts' => 'Operational sky is clear!',
        'operational_clear' => 'No urgent alerts requiring immediate attention.',
        'no_hearings_today' => 'No hearings scheduled for today.',
        'no_tasks' => 'No pending tasks found.',
    ],
];
