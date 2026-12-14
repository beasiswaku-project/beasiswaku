<?php

namespace App\Support\Teks;

/**
 * Estimates reading time for articles (tips/panduan).
 */
class WaktuBaca
{
    public const KATA_PER_MENIT = 200;

    public static function menit(string $teks, int $kataPerMenit = self::KATA_PER_MENIT): int
    {
        return max(1, (int) ceil(HitungKata::kata($teks) / $kataPerMenit));
    }

    public static function label(string $teks): string
    {
        return self::menit($teks).' menit baca';
    }
}
