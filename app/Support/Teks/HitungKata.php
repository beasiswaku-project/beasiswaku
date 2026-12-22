<?php

namespace App\Support\Teks;

/**
 * Counts words and characters of article or testimonial content.
 */
class HitungKata
{
    public static function kata(string $teks): int
    {
        $teks = BersihkanHtml::teks($teks);

        return $teks === '' ? 0 : count(preg_split('/\s+/u', $teks));
    }

    public static function karakter(string $teks, bool $denganSpasi = true): int
    {
        $teks = BersihkanHtml::teks($teks);

        return mb_strlen($denganSpasi ? $teks : (string) preg_replace('/\s+/u', '', $teks));
    }
}
