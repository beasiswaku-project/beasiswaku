<?php

namespace App\Enums;

enum StatusModerasi: string
{
    case Menunggu = 'menunggu';
    case Disetujui = 'disetujui';
    case Ditolak = 'ditolak';

    /**
     * Human readable label for the moderation status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Menunggu => 'Menunggu moderasi',
            self::Disetujui => 'Ditampilkan',
            self::Ditolak => 'Ditolak',
        };
    }

    /**
     * Tailwind classes for the status badge.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::Menunggu => 'bg-gray-100 text-gray-600',
            self::Disetujui => 'bg-green-50 text-green-700',
            self::Ditolak => 'bg-red-50 text-red-700',
        };
    }
}
