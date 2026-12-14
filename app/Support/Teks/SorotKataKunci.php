<?php

namespace App\Support\Teks;

/**
 * Wraps search keywords in a highlight tag. The text is escaped first.
 */
class SorotKataKunci
{
    public static function sorot(string $teks, string $kataKunci, string $tag = 'mark'): string
    {
        $aman = htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
        $kata = array_filter(preg_split('/\s+/u', trim($kataKunci)));

        if ($kata === []) {
            return $aman;
        }

        $pola = implode('|', array_map(
            fn (string $k) => preg_quote(htmlspecialchars($k, ENT_QUOTES, 'UTF-8'), '/'),
            $kata,
        ));

        return (string) preg_replace("/({$pola})/iu", "<{$tag}>$1</{$tag}>", $aman);
    }
}
