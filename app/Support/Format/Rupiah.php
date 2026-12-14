<?php

namespace App\Support\Format;

/**
 * Formats nominal values (dana beasiswa, pencairan) as Indonesian Rupiah.
 */
class Rupiah
{
    public static function format(int|float $nominal, bool $denganPrefix = true): string
    {
        $angka = number_format(abs($nominal), 0, ',', '.');
        $tanda = $nominal < 0 ? '-' : '';

        return $denganPrefix ? "{$tanda}Rp {$angka}" : "{$tanda}{$angka}";
    }

    /**
     * Converts a formatted string such as "Rp 1.500.000" back to an integer.
     */
    public static function keAngka(string $teks): int
    {
        $negatif = str_contains($teks, '-');
        $angka = (int) preg_replace('/[^0-9]/', '', explode(',', $teks)[0]);

        return $negatif ? -$angka : $angka;
    }
}
