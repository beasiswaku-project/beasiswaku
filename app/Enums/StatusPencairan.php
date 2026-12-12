<?php

namespace App\Enums;

enum StatusPencairan: string
{
    case Menunggu = 'menunggu';
    case Dicairkan = 'dicairkan';
    case Gagal = 'gagal';

    /**
     * Human readable label for the disbursement status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Menunggu => 'Diproses',
            self::Dicairkan => 'Cair',
            self::Gagal => 'Gagal',
        };
    }

    /**
     * Tailwind classes for the status badge.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::Menunggu => 'bg-amber-50 text-amber-700',
            self::Dicairkan => 'bg-green-50 text-green-700',
            self::Gagal => 'bg-red-50 text-red-700',
        };
    }
}
