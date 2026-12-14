<?php

namespace App\Support\Format;

/**
 * Formats ratios and percentages using the Indonesian decimal comma.
 */
class Persen
{
    public static function format(float $nilai, int $desimal = 1): string
    {
        return number_format($nilai, $desimal, ',', '.').'%';
    }

    public static function dariRasio(int|float $bagian, int|float $total, int $desimal = 1): string
    {
        return self::format(self::hitung($bagian, $total), $desimal);
    }

    public static function hitung(int|float $bagian, int|float $total): float
    {
        if ($total == 0) {
            return 0.0;
        }

        return $bagian / $total * 100;
    }
}
