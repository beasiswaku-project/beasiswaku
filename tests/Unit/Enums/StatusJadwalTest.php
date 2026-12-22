<?php

namespace Tests\Unit\Enums;

use App\Enums\StatusJadwal;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class StatusJadwalTest extends TestCase
{
    public function test_admin_can_only_pick_active_or_finished_in_the_edit_form(): void
    {
        $this->assertSame([StatusJadwal::Dijadwalkan, StatusJadwal::Selesai], StatusJadwal::dapatDipilihAdmin());
        $this->assertNotContains(StatusJadwal::Dibatalkan, StatusJadwal::dapatDipilihAdmin());
    }

    /**
     * @return array<string, array{StatusJadwal, bool}>
     */
    public static function dapatDiubah(): array
    {
        return [
            'dijadwalkan' => [StatusJadwal::Dijadwalkan, true],
            'selesai' => [StatusJadwal::Selesai, true],
            'dibatalkan' => [StatusJadwal::Dibatalkan, false],
        ];
    }

    #[DataProvider('dapatDiubah')]
    public function test_only_a_cancelled_appointment_is_locked(StatusJadwal $status, bool $dapatDiubah): void
    {
        $this->assertSame($dapatDiubah, $status->isDapatDiubah());
    }

    public function test_labels_and_badge_classes_are_unique(): void
    {
        $label = array_map(fn (StatusJadwal $status): string => $status->label(), StatusJadwal::cases());
        $badge = array_map(fn (StatusJadwal $status): string => $status->badgeClass(), StatusJadwal::cases());

        $this->assertCount(count(StatusJadwal::cases()), array_unique($label));
        $this->assertCount(count(StatusJadwal::cases()), array_unique($badge));
    }

    public function test_is_created_from_the_stored_value(): void
    {
        $this->assertSame(StatusJadwal::Dijadwalkan, StatusJadwal::from('dijadwalkan'));
        $this->assertSame(StatusJadwal::Selesai, StatusJadwal::from('selesai'));
        $this->assertSame(StatusJadwal::Dibatalkan, StatusJadwal::from('dibatalkan'));
        $this->assertNull(StatusJadwal::tryFrom('ditunda'));
    }
}
