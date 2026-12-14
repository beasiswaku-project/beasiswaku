<?php

namespace App\Support\Statistik;

/**
 * Percentile with linear interpolation between closest ranks.
 */
class Persentil
{
    /**
     * @param  array<int|float>  $nilai
     */
    public static function hitung(array $nilai, float $persen): float
    {
        if ($persen < 0 || $persen > 100) {
            throw new \InvalidArgumentException('Persentil harus antara 0 dan 100.');
        }

        if ($nilai === []) {
            return 0.0;
        }

        $nilai = array_values($nilai);
        sort($nilai);

        $posisi = ($persen / 100) * (count($nilai) - 1);
        $bawah = (int) floor($posisi);
        $atas = (int) ceil($posisi);

        return $nilai[$bawah] + ($nilai[$atas] - $nilai[$bawah]) * ($posisi - $bawah);
    }

    /**
     * @param  array<int|float>  $nilai
     * @return array{q1: float, q2: float, q3: float}
     */
    public static function kuartil(array $nilai): array
    {
        return [
            'q1' => self::hitung($nilai, 25),
            'q2' => self::hitung($nilai, 50),
            'q3' => self::hitung($nilai, 75),
        ];
    }
}
