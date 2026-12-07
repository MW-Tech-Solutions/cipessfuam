<?php

namespace App\Services;

/**
 * Purifies rich-text CMS HTML fields to prevent XSS while preserving
 * clean editorial formatting.
 */
class HtmlSanitizer
{
    private const ALLOWED_TAGS = '<p><br><strong><b><em><i><u><ul><ol><li><h3><h4><h5><blockquote><a><hr>';

    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        // Remove script/style/iframe blocks including inner text
        $cleaned = preg_replace('#<(script|style|iframe|object|embed)[^>]*>.*?</\1>#is', '', $html) ?? '';

        // Strip disallowed tags
        $cleaned = strip_tags($cleaned, self::ALLOWED_TAGS);

        // Strip inline JS event handlers (onclick, onerror, onload, etc.)
        $cleaned = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $cleaned) ?? '';

        // Neutralize javascript: or data: protocols in href attributes
        $cleaned = preg_replace('/href\s*=\s*(["\'])\s*(?:javascript|data|vbscript):[^"\']*\1/i', 'href="#"', $cleaned) ?? '';

        return trim($cleaned);
    }
}
