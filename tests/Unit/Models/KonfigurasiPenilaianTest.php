<?php

namespace Tests\Unit\Models;

use App\Models\KonfigurasiPenilaian;
use PHPUnit\Framework\TestCase;

class KonfigurasiPenilaianTest extends TestCase
{
    public function test_default_final_score_weights_sum_to_one(): void
    {
        $this->assertEqualsWithDelta(1.0, array_sum(KonfigurasiPenilaian::BOBOT_AWAL), 0.0001);
    }

    public function test_default_economic_weights_sum_to_one(): void
    {
        $this->assertEqualsWithDelta(1.0, array_sum(KonfigurasiPenilaian::BOBOT_EKONOMI_AWAL), 0.0001);
    }

    public function test_default_income_brackets_are_ordered_and_within_scale(): void
    {
        $batas = KonfigurasiPenilaian::BATAS_PENGHASILAN_AWAL;

        foreach ($batas as $indeks => $item) {
            $this->assertGreaterThanOrEqual(0, $item['skor']);
            $this->assertLessThanOrEqual(100, $item['skor']);

            if ($indeks > 0) {
                $this->assertGreaterThan($batas[$indeks - 1]['maksimum'], $item['maksimum'], 'Batas penghasilan harus menaik.');
                $this->assertLessThan($batas[$indeks - 1]['skor'], $item['skor'], 'Skor harus menurun seiring naiknya penghasilan.');
            }
        }
    }

    public function test_default_thresholds_reuse_the_income_brackets(): void
    {
        $this->assertSame(KonfigurasiPenilaian::BATAS_PENGHASILAN_AWAL, KonfigurasiPenilaian::AMBANG_AWAL['batas_penghasilan']);
    }

    public function test_missing_weights_fall_back_to_the_defaults(): void
    {
        $konfigurasi = new KonfigurasiPenilaian;
        $konfigurasi->bobot = ['ekonomi' => 0.5];

        $bobot = $konfigurasi->bobotNilaiAkhir();

        $this->assertSame(0.5, $bobot['ekonomi']);
        $this->assertSame(KonfigurasiPenilaian::BOBOT_AWAL['ipk'], $bobot['ipk']);
        $this->assertSame(array_keys(KonfigurasiPenilaian::BOBOT_AWAL), array_keys($bobot));
        $this->assertSame(KonfigurasiPenilaian::BOBOT_EKONOMI_AWAL, $konfigurasi->bobotSkorEkonomi());
    }

    public function test_missing_thresholds_fall_back_to_the_defaults(): void
    {
        $konfigurasi = new KonfigurasiPenilaian;

        $this->assertSame(4, $konfigurasi->desilDtsenMaksimum());
        $this->assertSame(1_000_000, $konfigurasi->ambangKurangMampu());
        $this->assertSame(KonfigurasiPenilaian::BATAS_PENGHASILAN_AWAL, $konfigurasi->batasPenghasilan());
    }

    public function test_income_brackets_are_sorted_from_the_lowest_limit(): void
    {
        $konfigurasi = new KonfigurasiPenilaian;
        $konfigurasi->ambang = [
            'batas_penghasilan' => [
                ['maksimum' => 2_000_000, 'skor' => 40],
                ['maksimum' => 500_000, 'skor' => 100],
                ['maksimum' => 1_000_000, 'skor' => 70],
            ],
        ];

        $this->assertSame([500_000, 1_000_000, 2_000_000], array_column($konfigurasi->batasPenghasilan(), 'maksimum'));
    }
}
