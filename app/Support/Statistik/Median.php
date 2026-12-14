<?php

namespace App\Support\Statistik;

/**
 * Middle value of a data set.
 */
class Median
{
    /**
     * @param  array<int|float>  $nilai
     */
    public static function hitung(array $nilai): float
    {
        if ($nilai === []) {
            return 0.0;
        }

        $nilai = array_values($nilai);
        sort($nilai);
        $tengah = intdiv(count($nilai), 2);

        return count($nilai) % 2 === 1
            ? (float) $nilai[$tengah]
            : ($nilai[$tengah - 1] + $nilai[$tengah]) / 2;
    }
}
