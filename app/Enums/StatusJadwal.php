<?php

namespace App\Enums;

enum StatusJadwal: string
{
    case Dijadwalkan = 'dijadwalkan';
    case Selesai = 'selesai';
    case Dibatalkan = 'dibatalkan';

    /**
     * Human readable label for the interview schedule status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Dijadwalkan => 'Dijadwalkan',
            self::Selesai => 'Selesai',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    /**
     * Tailwind classes for the status badge.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::Dijadwalkan => 'bg-blue-50 text-blue-700',
            self::Selesai => 'bg-green-50 text-green-700',
            self::Dibatalkan => 'bg-gray-100 text-gray-600',
        };
    }

    /**
     * Statuses an admin can pick when editing an appointment. Cancelling has
     * its own action, so it is not part of the edit form.
     *
     * @return list<self>
     */
    public static function dapatDipilihAdmin(): array
    {
        return [self::Dijadwalkan, self::Selesai];
    }

    /**
     * A cancelled appointment is kept as history and can no longer be changed.
     */
    public function isDapatDiubah(): bool
    {
        return $this !== self::Dibatalkan;
    }
}
