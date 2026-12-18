<?php

namespace Tests\Unit\Enums;

use App\Enums\StatusTahap;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class StatusTahapTest extends TestCase
{
    public function test_level_increases_along_the_flow(): void
    {
        $tingkat = array_map(fn (StatusTahap $status): int => $status->tingkat(), StatusTahap::cases());

        $this->assertSame([0, 1, 2], $tingkat);
    }

    /**
     * @return array<string, array{StatusTahap, StatusTahap, bool}>
     */
    public static function transisi(): array
    {
        return [
            'belum aktif ke aktif' => [StatusTahap::BelumMulai, StatusTahap::Berjalan, true],
            'belum aktif ke selesai' => [StatusTahap::BelumMulai, StatusTahap::Selesai, true],
            'aktif tetap aktif' => [StatusTahap::Berjalan, StatusTahap::Berjalan, true],
            'aktif ke selesai' => [StatusTahap::Berjalan, StatusTahap::Selesai, true],
            'aktif kembali ke belum aktif' => [StatusTahap::Berjalan, StatusTahap::BelumMulai, false],
            'selesai tetap selesai' => [StatusTahap::Selesai, StatusTahap::Selesai, true],
            'selesai kembali ke aktif' => [StatusTahap::Selesai, StatusTahap::Berjalan, false],
            'selesai kembali ke belum aktif' => [StatusTahap::Selesai, StatusTahap::BelumMulai, false],
        ];
    }

    #[DataProvider('transisi')]
    public function test_status_only_moves_forward(StatusTahap $asal, StatusTahap $tujuan, bool $diizinkan): void
    {
        $this->assertSame($diizinkan, $asal->isDapatDiubahKe($tujuan));
    }

    public function test_labels_and_badge_classes_are_unique(): void
    {
        $label = array_map(fn (StatusTahap $status): string => $status->label(), StatusTahap::cases());
        $badge = array_map(fn (StatusTahap $status): string => $status->badgeClass(), StatusTahap::cases());

        $this->assertCount(count(StatusTahap::cases()), array_unique($label));
        $this->assertCount(count(StatusTahap::cases()), array_unique($badge));
    }

    public function test_is_created_from_the_stored_value(): void
    {
        $this->assertSame(StatusTahap::BelumMulai, StatusTahap::from('belum_mulai'));
        $this->assertSame(StatusTahap::Berjalan, StatusTahap::from('berjalan'));
        $this->assertSame(StatusTahap::Selesai, StatusTahap::from('selesai'));
        $this->assertNull(StatusTahap::tryFrom('dibatalkan'));
    }
}
