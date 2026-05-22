<?php

namespace App\Services\AI;

class DocumentTypeClassifierService
{
    /**
     * Keywords mapped to document types.
     */
    protected const KEYWORD_MAP = [
        'complaint' => [
            'وكيل الملك', 'النيابة العامة', 'جريمة', 'شكاية', 'مشتكي', 'مشتكى به', 'جنحة', 'جناية'
        ],
        'contract' => [
            'عقد', 'اتفق الطرفان', 'التزامات', 'بند', 'طرف أول', 'طرف ثاني', 'مدة العقد', 'تراضي'
        ],
        'warning_notice' => [
            'إنذار', 'إعذار', 'ميسة في الدفع', 'أجل', 'تحذير', 'تحت طائلة', 'لجوء للقضاء'
        ],
        'petition' => [
            'مقال افتتاحي', 'المدعي', 'المدعى عليه', 'دعوى', 'مقال الرامي', 'الدعوى العمومية', 'رئيس المحكمة'
        ],
        'defense_memo' => [
            'مذكرة دفاع', 'مذكرة جوابية', 'مذكرة تعقيبية', 'دفاع', 'دفوع', 'بطلان الإجراءات', 'عدم قبول'
        ],
        'commercial_agreement' => [
            'اتفاقية تجارية', 'شراكة', 'شركة', 'سجل تجاري', 'أسهم', 'حصص', 'توزيع الأرباح', 'سرية'
        ],
    ];

    /**
     * Classify a document based on its text content.
     */
    public function classifyFromText(string $text): string
    {
        $scores = [];
        $text = mb_strtolower($text);

        foreach (self::KEYWORD_MAP as $type => $keywords) {
            $scores[$type] = 0;
            foreach ($keywords as $keyword) {
                // Count occurrences of each keyword
                $scores[$type] += mb_substr_count($text, mb_strtolower($keyword));
            }
        }

        // Sort by highest score
        arsort($scores);

        $topType = array_key_first($scores);
        $topScore = $scores[$topType] ?? 0;

        // Fallback to unknown or default if score is too low
        if ($topScore < 1) {
            return 'unknown';
        }

        return $topType;
    }
}
