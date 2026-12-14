<?php

namespace App\Support\Statistik;

/**
 * Arithmetic and weighted mean.
 */
class RataRata
{
    /**
     * @param  array<int|float>  $nilai
     */
    public static function hitung(array $nilai): float
    {
        return $nilai === [] ? 0.0 : array_sum($nilai) / count($nilai);
    }

    /**
     * @param  array<int|float>  $nilai
     * @param  array<int|float>  $bobot
     */
    public static function berbobot(array $nilai, array $bobot): float
    {
        if (count($nilai) !== count($bobot)) {
            throw new \InvalidArgumentException('Jumlah nilai dan bobot harus sama.');
        }

        $totalBobot = array_sum($bobot);

        if ($totalBobot == 0) {
            return 0.0;
        }

        return array_sum(array_map(fn ($n, $b) => $n * $b, array_values($nilai), array_values($bobot))) / $totalBobot;
    }
}
