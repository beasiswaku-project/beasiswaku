<?php

namespace App\Enums;

enum StatusTahap: string
{
    case BelumMulai = 'belum_mulai';
    case Berjalan = 'berjalan';
    case Selesai = 'selesai';

    /**
     * Human readable label for the stage status.
     */
    public function label(): string
    {
        return match ($this) {
            self::BelumMulai => 'Belum aktif',
            self::Berjalan => 'Aktif',
            self::Selesai => 'Selesai',
        };
    }

    /**
     * Tailwind classes for the status badge.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::BelumMulai => 'bg-gray-100 text-gray-600',
            self::Berjalan => 'bg-blue-50 text-blue-700',
            self::Selesai => 'bg-green-50 text-green-700',
        };
    }

    /**
     * Position in the one-way flow belum aktif → aktif → selesai.
     */
    public function tingkat(): int
    {
        return match ($this) {
            self::BelumMulai => 0,
            self::Berjalan => 1,
            self::Selesai => 2,
        };
    }

    /**
     * A stage can keep its status or move forward, but never go back, so the
     * selection history stays traceable.
     */
    public function isDapatDiubahKe(self $tujuan): bool
    {
        return $tujuan->tingkat() >= $this->tingkat();
    }
}
