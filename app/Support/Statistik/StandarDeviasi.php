<?php

namespace App\Support\Statistik;

/**
 * Population and sample standard deviation.
 */
class StandarDeviasi
{
    /**
     * @param  array<int|float>  $nilai
     */
    public static function populasi(array $nilai): float
    {
        return count($nilai) === 0 ? 0.0 : sqrt(self::jumlahKuadrat($nilai) / count($nilai));
    }

    /**
     * @param  array<int|float>  $nilai
     */
    public static function sampel(array $nilai): float
    {
        return count($nilai) < 2 ? 0.0 : sqrt(self::jumlahKuadrat($nilai) / (count($nilai) - 1));
    }

    /**
     * @param  array<int|float>  $nilai
     */
    private static function jumlahKuadrat(array $nilai): float
    {
        $rata = RataRata::hitung($nilai);

        return array_sum(array_map(fn ($n) => ($n - $rata) ** 2, $nilai));
    }
}
