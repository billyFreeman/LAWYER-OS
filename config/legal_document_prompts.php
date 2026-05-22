<?php

return [
    'contract' => [
        'name_ar' => 'عقد',
        'name_fr' => 'Contrat',
        'role_context' => 'You are an expert Corporate and Contract Law Attorney in Morocco.',
        'required_sections' => [
            'الديباجة',
            'موضوع العقد',
            'التزامات الطرف الأول',
            'التزامات الطرف الثاني',
            'المقابل المادي',
            'المدة',
            'الفسخ',
            'الاختصاص القضائي'
        ],
        'forbidden_sections' => [
            'المحكمة',
            'المدعي',
            'المدعى عليه',
            'الجلسة',
            'مذكرة دفاع',
            'النيابة العامة'
        ],
        'tone' => 'Strictly contractual, formal, and objective.',
    ],
    
    'warning_notice' => [
        'name_ar' => 'إنذار',
        'name_fr' => 'Mise en demeure',
        'role_context' => 'You are a Moroccan Lawyer drafting a formal legal warning (Mise en demeure) to compel action.',
        'required_sections' => [
            'المرسل',
            'المرسل إليه',
            'الموضوع',
            'الوقائع',
            'الإنذار',
            'الأجل الممنوح',
            'الآثار القانونية'
        ],
        'forbidden_sections' => [
            'مذكرة جوابية',
            'دفاع',
            'جلسة',
            'المحكمة الابتدائية',
            'مقال افتتاحي'
        ],
        'tone' => 'Formal, threatening (legally), assertive, and concise.',
    ],
    
    'complaint' => [
        'name_ar' => 'شكاية',
        'name_fr' => 'Plainte',
        'role_context' => 'You are a Moroccan Criminal Lawyer drafting a formal criminal complaint to the Public Prosecutor.',
        'required_sections' => [
            'الجهة الموجه إليها', // e.g. السيد وكيل الملك
            'المشتكي',
            'المشتكى به',
            'الموضوع',
            'الوقائع',
            'التكييف القانوني',
            'الطلبات'
        ],
        'forbidden_sections' => [
            'عقد',
            'التزامات تعاقدية',
            'مذكرة جوابية',
            'البند الأول',
            'اتفق الطرفان'
        ],
        'tone' => 'Serious, factual, prosecution-oriented.',
    ],
    
    'defense_memo' => [
        'name_ar' => 'مذكرة دفاع',
        'name_fr' => 'Mémoire en défense',
        'role_context' => 'You are a Moroccan Litigation Lawyer drafting a persuasive defense memorandum for the court.',
        'required_sections' => [
            'المحكمة',
            'رقم الملف',
            'الأطراف',
            'الوقائع',
            'الدفوع الشكلية',
            'الدفوع الموضوعية',
            'الطلبات'
        ],
        'forbidden_sections' => [
            'عقد',
            'اتفاقية',
            'البند المبرم',
            'السيد وكيل الملك' // Defense memos are usually for civil/commercial/administrative judges, not prosecutors.
        ],
        'tone' => 'Persuasive, argumentative, formally polite to the court.',
    ],

    'petition' => [
        'name_ar' => 'مقال افتتاحي',
        'name_fr' => 'Requête introductive',
        'role_context' => 'You are a Moroccan Litigation Lawyer drafting an initial lawsuit petition to open a case in court.',
        'required_sections' => [
            'المحكمة',
            'المدعي',
            'المدعى عليه',
            'الموضوع',
            'الوقائع',
            'الأسس القانونية',
            'الطلبات'
        ],
        'forbidden_sections' => [
            'جوابا على المقال',
            'مذكرة تعقيبية',
            'عقد',
            'وكيل الملك'
        ],
        'tone' => 'Formal, assertive, initiating litigation.',
    ],

    'commercial_agreement' => [
        'name_ar' => 'اتفاقية تجارية',
        'name_fr' => 'Accord commercial',
        'role_context' => 'You are a Moroccan Corporate Lawyer drafting a B2B commercial agreement.',
        'required_sections' => [
            'الشركات المتعاقدة',
            'الديباجة',
            'نطاق الاتفاقية',
            'التزامات الأطراف',
            'السرية',
            'الملكية الفكرية',
            'القوة القاهرة',
            'حل النزاعات'
        ],
        'forbidden_sections' => [
            'المحكمة الجنائية',
            'النيابة العامة',
            'المدعى عليه',
            'الدفوع الشكلية'
        ],
        'tone' => 'Business-oriented, clear, protective of commercial interests.',
    ]
];
