<?php

namespace App\Support\Format;

use DateTimeImmutable;
use DateTimeInterface;

/**
 * Formats dates using Indonesian day and month names.
 */
class Tanggal
{
    private const BULAN = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    private const HARI = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    public static function indonesia(DateTimeInterface|string $tanggal, bool $denganHari = false): string
    {
        $tanggal = self::keObjek($tanggal);
        $teks = $tanggal->format('j').' '.self::BULAN[(int) $tanggal->format('n')].' '.$tanggal->format('Y');

        return $denganHari ? self::HARI[(int) $tanggal->format('w')].', '.$teks : $teks;
    }

    public static function denganJam(DateTimeInterface|string $tanggal): string
    {
        $tanggal = self::keObjek($tanggal);

        return self::indonesia($tanggal).' pukul '.$tanggal->format('H.i');
    }

    public static function namaBulan(int $bulan): string
    {
        return self::BULAN[$bulan] ?? throw new \InvalidArgumentException("Bulan {$bulan} tidak valid.");
    }

    private static function keObjek(DateTimeInterface|string $tanggal): DateTimeInterface
    {
        return $tanggal instanceof DateTimeInterface ? $tanggal : new DateTimeImmutable($tanggal);
    }
}
