<?php

namespace App\Support\Teks;

/**
 * Shortens text for cards and previews without cutting words in half.
 */
class Ringkasan
{
    public static function potong(string $teks, int $maksimal = 150, string $akhiran = '…'): string
    {
        $teks = BersihkanHtml::teks($teks);

        if (mb_strlen($teks) <= $maksimal) {
            return $teks;
        }

        $potongan = mb_substr($teks, 0, $maksimal);
        $spasi = mb_strrpos($potongan, ' ');

        if ($spasi !== false && $spasi > $maksimal * 0.5) {
            $potongan = mb_substr($potongan, 0, $spasi);
        }

        return rtrim($potongan, ' ,.;:-').$akhiran;
    }

    public static function kalimatPertama(string $teks): string
    {
        $teks = BersihkanHtml::teks($teks);

        return preg_match('/^.+?[.!?](?=\s|$)/u', $teks, $cocok) ? $cocok[0] : $teks;
    }
}
