<?php

namespace App\Enums;

enum StatusPenerima: string
{
    case Aktif = 'aktif';
    case Dicabut = 'nonaktif';
    case Lulus = 'lulus';

    /**
     * Human readable label for the recipient status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Aktif => 'Aktif',
            self::Dicabut => 'Dicabut',
            self::Lulus => 'Lulus',
        };
    }

    /**
     * Tailwind classes for the status badge.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::Aktif => 'bg-green-50 text-green-700',
            self::Dicabut => 'bg-red-50 text-red-700',
            self::Lulus => 'bg-blue-50 text-blue-700',
        };
    }
}
