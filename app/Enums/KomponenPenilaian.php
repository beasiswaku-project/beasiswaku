<?php

namespace App\Enums;

/**
 * Score components entered manually by an admin. The economic score and the
 * GPA score are computed from the submission snapshot instead.
 */
enum KomponenPenilaian: string
{
    case Prestasi = 'prestasi';
    case Esai = 'esai';
    case Wawancara = 'wawancara';

    /**
     * Human readable label for the component.
     */
    public function label(): string
    {
        return match ($this) {
            self::Prestasi => 'Prestasi/organisasi',
            self::Esai => 'Esai',
            self::Wawancara => 'Wawancara',
        };
    }

    /**
     * The stage during which the component is scored (proposal PBI-14).
     */
    public function tahap(): NamaTahap
    {
        return match ($this) {
            self::Prestasi, self::Esai => NamaTahap::Administrasi,
            self::Wawancara => NamaTahap::Wawancara,
        };
    }
}
