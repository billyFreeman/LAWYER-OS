<?php

namespace App\Support\AI;

/**
 * AI Document Category Normalization Layer
 *
 * Centralizes normalization of AI-generated document category values
 * before persistence. Prevents CHECK constraint violations on category columns.
 *
 * Allowed domain values: contract | pleading | judgment | notice | correspondence | other
 *
 * @todo Align allowed values with the document_templates category enum in the DB.
 */
final class DocumentCategoryMapper
{
    private const ALLOWED = ['contract', 'pleading', 'judgment', 'notice', 'correspondence', 'other'];
    private const DEFAULT = 'other';

    public static function normalize(?string $category): string
    {
        $category = strtolower(trim((string) $category));

        return match ($category) {
            'contract', 'agreement', 'deed', 'عقد'                            => 'contract',
            'pleading', 'مقال', 'complaint', 'defense', 'memo', 'brief'       => 'pleading',
            'judgment', 'verdict', 'ruling', 'حكم', 'decision'               => 'judgment',
            'notice', 'warning', 'إنذار', 'notification', 'letter'           => 'notice',
            'correspondence', 'email', 'letter', 'مراسلة', 'communication'  => 'correspondence',
            default                                                           => self::DEFAULT,
        };
    }

    public static function isValid(string $category): bool
    {
        return in_array($category, self::ALLOWED, true);
    }

    public static function safe(?string $category): string
    {
        $normalized = self::normalize($category);
        return self::isValid($normalized) ? $normalized : self::DEFAULT;
    }
}
