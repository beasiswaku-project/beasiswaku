<?php

namespace App\Support\Format;

/**
 * Formats uploaded document sizes in a human readable way.
 */
class UkuranFile
{
    private const SATUAN = ['B', 'KB', 'MB', 'GB', 'TB'];

    public static function format(int $byte, int $desimal = 1): string
    {
        if ($byte < 1024) {
            return max($byte, 0).' B';
        }

        $pangkat = min((int) floor(log($byte, 1024)), count(self::SATUAN) - 1);
        $nilai = $byte / (1024 ** $pangkat);
        $angka = number_format($nilai, $desimal, ',', '.');

        if (str_contains($angka, ',')) {
            $angka = rtrim(rtrim($angka, '0'), ',');
        }

        return $angka.' '.self::SATUAN[$pangkat];
    }

    public static function melebihi(int $byte, int $batasKilobyte): bool
    {
        return $byte > $batasKilobyte * 1024;
    }
}
