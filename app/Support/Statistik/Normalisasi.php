<?php

namespace App\Support\Statistik;

/**
 * Rescales scores to a common range so different components can be compared.
 */
class Normalisasi
{
    /**
     * @template TKey of array-key
     *
     * @param  array<TKey, int|float>  $nilai
     * @return array<TKey, float>
     */
    public static function minMax(array $nilai, float $skala = 100): array
    {
        if ($nilai === []) {
            return [];
        }

        $min = min($nilai);
        $max = max($nilai);

        if ($max == $min) {
            return array_map(fn () => $skala, $nilai);
        }

        return array_map(fn ($n) => round(($n - $min) / ($max - $min) * $skala, 2), $nilai);
    }

    /**
     * @template TKey of array-key
     *
     * @param  array<TKey, int|float>  $nilai
     * @return array<TKey, float>
     */
    public static function zSkor(array $nilai): array
    {
        $rata = RataRata::hitung($nilai);
        $simpangan = StandarDeviasi::populasi($nilai);

        return array_map(fn ($n) => $simpangan == 0 ? 0.0 : round(($n - $rata) / $simpangan, 4), $nilai);
    }
}
