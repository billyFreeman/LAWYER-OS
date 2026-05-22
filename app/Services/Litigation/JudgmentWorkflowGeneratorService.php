<?php

namespace App\Services\Litigation;

use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class JudgmentWorkflowGeneratorService
{
    /**
     * Compiles custom, actionable task suggestions based on judgment details.
     */
    public function generateTasks(array $suggestions): array
    {
        $tasks = [];
        $judgmentNum = $suggestions['judgment_number'] ?? '';
        $plaintiff = $suggestions['plaintiff_name'] ?? '';
        $defendant = $suggestions['defendant_name'] ?? '';
        $court = $suggestions['court_name'] ?? '';
        $appealLimit = $suggestions['appeal_deadline'] ?? '';

        Log::info("JudgmentWorkflowGeneratorService generating task checklist for Judgment No: {$judgmentNum}");

        // 1. Notify Client task (High Priority, due in 2 days)
        $tasks[] = [
            'title' => "إشعار الموكل ({$plaintiff}) بمنطوق الحكم الصادر رقم {$judgmentNum}",
            'description' => "التواصل مع الموكل وإعلامه بالحكم الابتدائي الصادر عن {$court} ومناقشة خطوات الاستئناف أو التنفيذ.",
            'due_date' => Carbon::now()->addDays(2)->format('Y-m-d H:i:s'),
            'priority' => 'high'
        ];

        // 2. Request official execution copy (due in 5 days)
        $tasks[] = [
            'title' => "طلب النسخة التبليغية والتنفيذية للحكم رقم {$judgmentNum}",
            'description' => "تقديم طلب رسمي لكتابة الضبط بـ {$court} للحصول على نسخة قابلة للتنفيذ وصالحة للتبليغ.",
            'due_date' => Carbon::now()->addDays(5)->format('Y-m-d H:i:s'),
            'priority' => 'medium'
        ];

        // 3. Prepare Appeal Dossier (due based on appeal deadline)
        $appealDueDate = !empty($appealLimit) ? Carbon::parse($appealLimit)->subDays(3) : Carbon::now()->addDays(15);
        $tasks[] = [
            'title' => "إعداد المقال الاستئنافي ضد الحكم الابتدائي رقم {$judgmentNum}",
            'description' => "دراسة ثغرات الحكم الابتدائي وصياغة أوجه الاستئناف بشكل قانوني دقيق لتقديمه أمام محكمة الاستئناف المختصة.",
            'due_date' => $appealDueDate->format('Y-m-d H:i:s'),
            'priority' => 'high'
        ];

        // 4. Pay court appeal fees (due in 12 days)
        $tasks[] = [
            'title' => "تأدية الرسوم القضائية الخاصة بمسطرة الاستئناف",
            'description' => "مراجعة وحساب الرسوم القضائية الواجب دفعها لدى صندوق المحكمة لتسجيل مقال الاستئناف بشكل صحيح.",
            'due_date' => Carbon::now()->addDays(12)->format('Y-m-d H:i:s'),
            'priority' => 'medium'
        ];

        // 5. Appoint Judicial Officer for notification (due in 7 days)
        $tasks[] = [
            'title' => "تبليغ الحكم رقم {$judgmentNum} للمدعى عليه ({$defendant}) عبر مفوض قضائي",
            'description' => "تعيين مفوض قضائي تابع للدائرة الاستئنافية لتسليم نسخة الحكم للمحكوم عليه بشكل قانوني لبدء سريان آجال الاستئناف والطعن.",
            'due_date' => Carbon::now()->addDays(7)->format('Y-m-d H:i:s'),
            'priority' => 'high'
        ];

        return $tasks;
    }
}
