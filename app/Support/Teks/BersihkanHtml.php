<?php

namespace App\Support\Teks;

/**
 * Turns article HTML into plain text.
 */
class BersihkanHtml
{
    public static function teks(string $html): string
    {
        $html = (string) preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/is', ' ', $html);
        $html = (string) preg_replace('/<(br|\/p|\/div|\/li|\/h[1-6])\s*\/?>/i', ' ', $html);
        $teks = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim((string) preg_replace('/\s+/u', ' ', $teks));
    }
}
