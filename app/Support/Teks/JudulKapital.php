<?php

namespace App\Support\Teks;

/**
 * Title case that keeps Indonesian conjunctions and prepositions lower case.
 */
class JudulKapital
{
    private const KATA_KECIL = ['dan', 'di', 'ke', 'dari', 'yang', 'untuk', 'atau', 'pada', 'dengan', 'dalam', 'bagi', 'oleh'];

    public static function ubah(string $judul): string
    {
        $kata = preg_split('/\s+/u', trim(mb_strtolower($judul)));

        foreach ($kata as $i => $k) {
            if ($i === 0 || ! in_array($k, self::KATA_KECIL, true)) {
                $kata[$i] = mb_strtoupper(mb_substr($k, 0, 1)).mb_substr($k, 1);
            }
        }

        return implode(' ', $kata);
    }
}
