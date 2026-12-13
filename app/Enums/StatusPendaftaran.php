<?php

namespace App\Enums;

enum StatusPendaftaran: string
{
    case Draft = 'draft';
    case Dikirim = 'dikirim';
    case Verifikasi = 'verifikasi';
    case Seleksi = 'seleksi';
    case Lolos = 'lolos';
    case TidakLolos = 'tidak_lolos';
    case Diterima = 'diterima';

    /**
     * Human readable label for the registration status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::Dikirim => 'Dikirim',
            self::Verifikasi => 'Verifikasi berkas',
            self::Seleksi => 'Tahap seleksi',
            self::Lolos => 'Lolos',
            self::TidakLolos => 'Tidak lolos',
            self::Diterima => 'Diterima',
        };
    }

    /**
     * Tailwind classes for the status badge.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::Draft => 'bg-gray-100 text-gray-600',
            self::Dikirim, self::Verifikasi, self::Seleksi => 'bg-blue-50 text-blue-700',
            self::Lolos, self::Diterima => 'bg-green-50 text-green-700',
            self::TidakLolos => 'bg-red-50 text-red-700',
        };
    }

    /**
     * Statuses an admin may assign; a draft is only ever set by the system.
     *
     * @return list<self>
     */
    public static function untukAdmin(): array
    {
        return array_values(array_filter(self::cases(), fn (self $status): bool => $status !== self::Draft));
    }

    /**
     * Statuses an admin may move a registration to from this one. The flow
     * goes forward one stage at a time, may step back one stage to correct a
     * mistake, and can end in rejection. Drafts belong to the student, and an
     * accepted registration is changed through the recipient page instead.
     *
     * @return list<self>
     */
    public function transisiAdmin(): array
    {
        return match ($this) {
            self::Draft, self::Diterima => [],
            self::Dikirim => [self::Verifikasi, self::TidakLolos],
            self::Verifikasi => [self::Dikirim, self::Seleksi, self::TidakLolos],
            self::Seleksi => [self::Verifikasi, self::Lolos, self::TidakLolos],
            self::Lolos => [self::Seleksi, self::TidakLolos],
            self::TidakLolos => [self::Verifikasi, self::Seleksi],
        };
    }

    public function isDapatDiubahKe(self $tujuan): bool
    {
        return in_array($tujuan, $this->transisiAdmin(), true);
    }
}
