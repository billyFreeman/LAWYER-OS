<?php

return [
    'greeting' => 'صباح الخير، :name',
    'actions' => [
        'refresh' => 'تحديث الموجز',
        'view_all' => 'عرض الكل',
    ],
    'sections' => [
        'urgent_alerts' => 'تنبيهات الأولويات التشغيلية',
        'today_schedule' => 'الجدول الزمني للتقاضي اليوم',
        'financial' => 'ملخص مالي',
        'tasks' => 'المهام المعلقة',
        'signatures' => 'التوقيعات المطلوبة',
    ],
    'stats' => [
        'hearings' => 'جلسات اليوم',
        'tasks' => 'مهام مفتوحة',
    ],
    'priority' => [
        'low' => 'أولوية منخفضة',
        'medium' => 'أولوية عادية',
        'high' => 'أولوية عالية',
        'critical' => 'أولوية حرجة',
    ],
    'filters' => [
        'all' => 'الكل',
        'critical' => 'حرجة',
        'high' => 'عالية',
        'medium' => 'عادية',
    ],
    'financial' => [
        'monthly_revenue' => 'الدخل الشهري',
        'recoverables' => 'مصاريف غير مستردة',
    ],
    'alerts' => [
        'hearing_tomorrow_title' => 'جلسة قادمة',
        'hearing_tomorrow_msg' => 'هناك جلسة مجدولة غداً للقضية ":case" في الساعة :time.',
        'overdue_action_title' => 'إجراء متأخر',
        'overdue_action_msg' => 'الإجراء الإجرائي ":title" متأخر عن موعده.',
        'urgent_appeal_title' => 'عاجل: موعد الاستئناف',
        'urgent_appeal_msg' => 'الموعد النهائي للاستئناف للقضية ":case" خلال أقل من 48 ساعة.',
        'signature_expiring_title' => 'انتهاء صلاحية التوقيع',
        'signature_expiring_msg' => 'طلب التوقيع لـ ":document" ينتهي اليوم.',
        'overdue_billing_title' => 'فواتير متأخرة',
        'overdue_billing_msg' => 'هناك :count فواتير متأخرة الدفع.',
        'high_recoverables_title' => 'رصيد مرتفع للمصاريف المستردة',
        'high_recoverables_msg' => 'وصلت المصاريف المستردة غير المدفوعة إلى :amount درهم.',
        'overdue_tasks_title' => 'مهام متأخرة',
        'overdue_tasks_msg' => 'لديك :count مهام تجاوزت تاريخ الاستحقاق.',
        'inactive_case_title' => 'تنبيه قضية غير نشطة',
        'inactive_case_msg' => 'القضية ":case" لم تشهد أي نشاط منذ :days يوماً.',
        'expires_soon' => 'تنتهي قريباً',
    ],
    'messages' => [
        'refreshed' => 'تم تحديث الموجز اليومي بنجاح.',
        'no_alerts' => 'لا توجد تنبيهات عاجلة!',
        'operational_clear' => 'لا توجد تنبيهات تتطلب اهتماماً فورياً.',
        'no_hearings_today' => 'لا توجد جلسات مجدولة لهذا اليوم.',
        'no_tasks' => 'لا توجد مهام معلقة.',
    ],
];
