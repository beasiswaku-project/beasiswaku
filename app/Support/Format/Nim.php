<?php

namespace App\Support\Format;

/**
 * Normalises and masks student identification numbers (NIM).
 */
class Nim
{
    public static function normalisasi(string $nim): string
    {
        return strtoupper((string) preg_replace('/[^A-Za-z0-9]/', '', $nim));
    }

    /**
     * Hides the middle digits so a NIM can be shown on public pages.
     */
    public static function samarkan(string $nim, int $tampil = 3): string
    {
        $nim = self::normalisasi($nim);
        $panjang = strlen($nim);

        if ($panjang <= $tampil * 2) {
            return $nim;
        }

        return substr($nim, 0, $tampil).str_repeat('*', $panjang - $tampil * 2).substr($nim, -$tampil);
    }

    /**
     * Reads the intake year from the first two digits (e.g. 22xxxx → 2022).
     */
    public static function angkatan(string $nim): ?int
    {
        $nim = self::normalisasi($nim);

        if (! preg_match('/^(\d{2})/', $nim, $cocok)) {
            return null;
        }

        return 2000 + (int) $cocok[1];
    }
}
