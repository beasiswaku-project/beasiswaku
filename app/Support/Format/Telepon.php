<?php

namespace App\Support\Format;

/**
 * Normalises Indonesian mobile numbers to the +62 format and back.
 */
class Telepon
{
    public static function normalisasi(string $nomor): ?string
    {
        $digit = (string) preg_replace('/\D/', '', $nomor);

        if (str_starts_with($digit, '62')) {
            $digit = substr($digit, 2);
        } elseif (str_starts_with($digit, '0')) {
            $digit = substr($digit, 1);
        }

        if (! preg_match('/^8\d{8,11}$/', $digit)) {
            return null;
        }

        return '+62'.$digit;
    }

    /**
     * Formats a number for display, e.g. 0812-3456-7890.
     */
    public static function tampil(string $nomor): ?string
    {
        $normal = self::normalisasi($nomor);

        if ($normal === null) {
            return null;
        }

        $lokal = '0'.substr($normal, 3);

        return implode('-', array_filter([
            substr($lokal, 0, 4),
            substr($lokal, 4, 4),
            substr($lokal, 8),
        ], fn (string $bagian) => $bagian !== ''));
    }

    public static function tautanWhatsapp(string $nomor): ?string
    {
        $normal = self::normalisasi($nomor);

        return $normal === null ? null : 'https://wa.me/'.ltrim($normal, '+');
    }
}
