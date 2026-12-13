<?php

namespace Tests\Unit;

use App\Enums\StatusPendaftaran;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class StatusPendaftaranTest extends TestCase
{
    /**
     * @return array<string, array{StatusPendaftaran, list<StatusPendaftaran>}>
     */
    public static function transisi(): array
    {
        return [
            'draf' => [StatusPendaftaran::Draft, []],
            'dikirim' => [StatusPendaftaran::Dikirim, [StatusPendaftaran::Verifikasi, StatusPendaftaran::TidakLolos]],
            'verifikasi' => [StatusPendaftaran::Verifikasi, [StatusPendaftaran::Dikirim, StatusPendaftaran::Seleksi, StatusPendaftaran::TidakLolos]],
            'seleksi' => [StatusPendaftaran::Seleksi, [StatusPendaftaran::Verifikasi, StatusPendaftaran::Lolos, StatusPendaftaran::TidakLolos]],
            'lolos' => [StatusPendaftaran::Lolos, [StatusPendaftaran::Seleksi, StatusPendaftaran::TidakLolos]],
            'tidak lolos' => [StatusPendaftaran::TidakLolos, [StatusPendaftaran::Verifikasi, StatusPendaftaran::Seleksi]],
            'diterima' => [StatusPendaftaran::Diterima, []],
        ];
    }

    /**
     * @param  list<StatusPendaftaran>  $tujuan
     */
    #[DataProvider('transisi')]
    public function test_admin_transitions_per_status(StatusPendaftaran $asal, array $tujuan): void
    {
        $this->assertSame($tujuan, $asal->transisiAdmin());
    }

    public function test_no_status_can_move_to_draft_or_accepted_through_the_admin_form(): void
    {
        foreach (StatusPendaftaran::cases() as $status) {
            $this->assertFalse($status->isDapatDiubahKe(StatusPendaftaran::Draft), "{$status->value} → draft");
            $this->assertFalse($status->isDapatDiubahKe(StatusPendaftaran::Diterima), "{$status->value} → diterima");
        }
    }

    public function test_is_dapat_diubah_ke_follows_the_transition_list(): void
    {
        $this->assertTrue(StatusPendaftaran::Dikirim->isDapatDiubahKe(StatusPendaftaran::Verifikasi));
        $this->assertFalse(StatusPendaftaran::Dikirim->isDapatDiubahKe(StatusPendaftaran::Lolos));
    }
}
