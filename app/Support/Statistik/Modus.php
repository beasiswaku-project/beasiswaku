<?php

namespace App\Support\Statistik;

/**
 * Most frequent value(s) in a data set.
 */
class Modus
{
    /**
     * @param  array<int|string>  $nilai
     * @return list<int|string>
     */
    public static function hitung(array $nilai): array
    {
        if ($nilai === []) {
            return [];
        }

        $frekuensi = array_count_values($nilai);
        $maksimal = max($frekuensi);

        if ($maksimal === 1 && count($frekuensi) > 1) {
            return [];
        }

        $modus = array_keys(array_filter($frekuensi, fn (int $f) => $f === $maksimal));
        sort($modus);

        return $modus;
    }
}
