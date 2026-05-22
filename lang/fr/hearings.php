<?php

return [
    'title' => 'Gestion des Audiences',
    'subtitle' => 'Suivez et gérez toutes les sessions de tribunal et les audiences procédurales.',
    'create_subtitle' => 'Planifiez une nouvelle session de tribunal pour un dossier.',
    'edit_subtitle' => 'Mettre à jour les détails de la procédure pour cette session.',
    'calendar_title' => 'Calendrier Judiciaire',
    'calendar_subtitle' => 'Calendrier interactif de toutes les sessions de litige du cabinet.',
    'add_hearing' => 'Planifier une Audience',
    'edit_hearing' => 'Modifier l\'Audience',
    'view_calendar' => 'Vue Calendrier',
    'view_list' => 'Vue Liste',
    'back_to_list' => 'Retour à la Liste',
    'total_count' => 'Total',
    'tbd' => 'À déterminer',
    'na' => 'N/A',
    'related_case' => 'Affaire Liée',
    'logistics' => 'Logistique Judiciaire',
    'representation' => 'Représentation',
    'outcome_details' => 'Résultat de la Session',
    'complete_session' => 'Enregistrer le Résultat',
    'mark_completed' => 'Marquer comme Terminée',
    'result' => 'Résultat Final',
    'summary' => 'Résumé du Jugement',
    'assigned_lawyer' => 'Avocat Chargé',
    
    'stats' => [
        'total' => 'Total des Audiences',
        'upcoming' => 'À Venir',
        'today' => 'Aujourd\'hui',
        'next' => 'Prochaine Audience',
        'completed' => 'Terminées',
        'postponed' => 'Reportées',
    ],

    'table' => [
        'date' => 'Date & Heure',
        'case' => 'Affaire',
        'type' => 'Type de Procédure',
        'court' => 'Juridiction / Tribunal',
        'status' => 'Statut',
        'actions' => 'Actions',
    ],

    'form' => [
        'case' => 'Dossier Juridique',
        'select_case' => 'Sélectionner une affaire...',
        'title' => 'Titre de la Session',
        'type' => 'Type d\'Audience',
        'date' => 'Date de l\'Audience',
        'court' => 'Tribunal / Cour',
        'select_court' => 'Sélectionner un tribunal...',
        'assigned_to' => 'Avocat Assigné',
        'unassigned' => 'Non Assigné',
        'courtroom' => 'Salle d\'Audience',
        'judge' => 'Nom du Juge',
        'clerk' => 'Nom du Greffier',
        'notes' => 'Notes de Procédure',
        'status' => 'Statut',
        'result' => 'Résultat Final',
        'summary' => 'Résumé du Jugement',
    ],

    'filter' => [
        'all_statuses' => 'Tous les Statuts',
        'all_types' => 'Tous les Types',
        'apply' => 'Appliquer les Filtres',
        'from' => 'De la date',
        'to' => 'À la date',
    ],

    'placeholders' => [
        'title' => 'ex: Première session de plaidoirie',
        'notes' => 'Entrez des notes de procédure ou des étapes de préparation...',
        'result' => 'Entrez le résultat final de la session...',
        'summary' => 'Points clés ou résumé du jugement...',
        'courtroom' => 'Numéro de salle',
        'judge' => 'Nom du juge',
        'clerk' => 'Nom du greffier',
    ],

    'status' => [
        'scheduled' => 'Planifiée',
        'completed' => 'Terminée',
        'postponed' => 'Reportée',
        'canceled' => 'Annulée',
    ],

    'types' => [
        'first_session' => 'Première Audience',
        'pleading'      => 'Plaidoirie',
        'deliberation'  => 'Délibéré',
        'expertise'     => 'Expertise',
        'witness'       => 'Audition de Témoins',
        'judgment'      => 'Prononcé du Jugement',
        'appeal'        => 'Appel',
        'execution'     => 'Exécution',
        'urgent'        => 'Audience Référé',
    ],

    'messages' => [
        'created' => 'Audience planifiée avec succès.',
        'updated' => 'Audience mise à jour avec succès.',
        'deleted' => 'Audience supprimée du calendrier.',
        'completed' => 'Audience marquée comme terminée avec résultat.',
    ],

    'empty' => [
        'title' => 'Aucune Audience Trouvée',
        'subtitle' => 'Commencez par planifier votre première session de tribunal.',
    ],

    'dashboard' => [
        'upcoming' => 'Prochaines Audiences',
        'today' => 'Audiences d\'Aujourd\'hui',
        'empty' => 'Aucune audience prévue pour le moment.',
    ],
];
