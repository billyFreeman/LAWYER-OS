<?php

return [
    'greeting' => 'Bonjour, :name',
    'actions' => [
        'refresh' => 'Actualiser le briefing',
        'view_all' => 'Voir tout',
    ],
    'sections' => [
        'urgent_alerts' => 'Alertes de priorité opérationnelle',
        'today_schedule' => 'Calendrier des litiges aujourd\'hui',
        'financial' => 'Instantané financier',
        'tasks' => 'Tâches en attente',
        'signatures' => 'Signatures en attente',
    ],
    'stats' => [
        'hearings' => 'Audiences aujourd\'hui',
        'tasks' => 'Tâches ouvertes',
    ],
    'priority' => [
        'low' => 'Priorité basse',
        'medium' => 'Priorité normale',
        'high' => 'Priorité haute',
        'critical' => 'Priorité critique',
    ],
    'filters' => [
        'all' => 'Toutes les alertes',
        'critical' => 'Critique',
        'high' => 'Haute',
        'medium' => 'Normale',
    ],
    'financial' => [
        'monthly_revenue' => 'Chiffre d\'affaires mensuel',
        'recoverables' => 'Frais récupérables impayés',
    ],
    'alerts' => [
        'hearing_tomorrow_title' => 'Audience à venir',
        'hearing_tomorrow_msg' => 'Audience prévue demain pour le dossier ":case" à :time.',
        'overdue_action_title' => 'Action de calendrier en retard',
        'overdue_action_msg' => 'L\'action procédurale ":title" est en retard.',
        'urgent_appeal_title' => 'URGENT : Délai d\'appel',
        'urgent_appeal_msg' => 'Le délai d\'appel pour le dossier ":case" est dans moins de 48 heures.',
        'signature_expiring_title' => 'Signature expirant',
        'signature_expiring_msg' => 'La demande de signature pour ":document" expire aujourd\'hui.',
        'overdue_billing_title' => 'Factures impayées',
        'overdue_billing_msg' => ':count factures sont en retard de paiement.',
        'high_recoverables_title' => 'Solde récupérable élevé',
        'high_recoverables_msg' => 'Les frais récupérables impayés ont atteint :amount DH.',
        'overdue_tasks_title' => 'Tâches en retard',
        'overdue_tasks_msg' => 'Vous avez :count tâches dont la date d\'échéance est dépassée.',
        'inactive_case_title' => 'Alerte dossier inactif',
        'inactive_case_msg' => 'Le dossier ":case" n\'a eu aucune activité depuis :days jours.',
        'expires_soon' => 'Expire bientôt',
    ],
    'messages' => [
        'refreshed' => 'Briefing quotidien mis à jour avec succès.',
        'no_alerts' => 'Ciel opérationnel dégagé !',
        'operational_clear' => 'Aucune alerte urgente ne nécessite une attention immédiate.',
        'no_hearings_today' => 'Aucune audience prévue pour aujourd\'hui.',
        'no_tasks' => 'Aucune tâche en attente trouvée.',
    ],
];
