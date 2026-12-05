<?php

namespace App\Enums;

enum StatusReview: string
{
    case Menunggu = 'menunggu';
    case Disetujui = 'disetujui';
    case Revisi = 'revisi';

    /**
     * Human readable label for the review status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Menunggu => 'Menunggu tinjauan',
            self::Disetujui => 'Disetujui',
            self::Revisi => 'Perlu revisi',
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
            self::Revisi => 'bg-amber-50 text-amber-700',
        };
    }
}
