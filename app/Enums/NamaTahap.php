<?php

namespace App\Enums;

/**
 * The fixed selection stages a program can activate (proposal PBI-13).
 */
enum NamaTahap: string
{
    case Administrasi = 'administrasi';
    case Wawancara = 'wawancara';
    case Penetapan = 'penetapan';

    /**
     * Human readable label for the stage.
     */
    public function label(): string
    {
        return match ($this) {
            self::Administrasi => 'Administrasi',
            self::Wawancara => 'Wawancara',
            self::Penetapan => 'Penetapan akhir',
        };
    }

    /**
     * What happens during the stage.
     */
    public function deskripsi(): string
    {
        return match ($this) {
            self::Administrasi => 'Verifikasi dokumen serta penilaian prestasi dan esai. Skor ekonomi dikunci saat tahap ini selesai.',
            self::Wawancara => 'Penilaian wawancara bagi pendaftar yang dokumen wajibnya valid.',
            self::Penetapan => 'Sistem menghitung nilai akhir dan peringkat; Admin menetapkan penerima.',
        };
    }

    /**
     * Default position of the stage in the selection flow.
     */
    public function urutanBawaan(): int
    {
        return match ($this) {
            self::Administrasi => 1,
            self::Wawancara => 2,
            self::Penetapan => 3,
        };
    }
}
