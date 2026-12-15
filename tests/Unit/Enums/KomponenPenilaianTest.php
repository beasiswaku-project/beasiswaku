<?php

namespace Tests\Unit\Enums;

use App\Enums\KomponenPenilaian;
use App\Enums\NamaTahap;
use App\Models\KonfigurasiPenilaian;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class KomponenPenilaianTest extends TestCase
{
    /**
     * @return array<string, array{KomponenPenilaian, NamaTahap}>
     */
    public static function tahapPerKomponen(): array
    {
        return [
            'prestasi' => [KomponenPenilaian::Prestasi, NamaTahap::Administrasi],
            'esai' => [KomponenPenilaian::Esai, NamaTahap::Administrasi],
            'wawancara' => [KomponenPenilaian::Wawancara, NamaTahap::Wawancara],
        ];
    }

    #[DataProvider('tahapPerKomponen')]
    public function test_component_is_scored_in_its_stage(KomponenPenilaian $komponen, NamaTahap $tahap): void
    {
        $this->assertSame($tahap, $komponen->tahap());
    }

    public function test_no_component_is_entered_manually_in_the_final_stage(): void
    {
        foreach (KomponenPenilaian::cases() as $komponen) {
            $this->assertNotSame(NamaTahap::Penetapan, $komponen->tahap(), "{$komponen->value} tidak boleh dinilai manual pada tahap penetapan");
        }
    }

    public function test_every_component_has_a_final_score_weight(): void
    {
        foreach (KomponenPenilaian::cases() as $komponen) {
            $this->assertArrayHasKey($komponen->value, KonfigurasiPenilaian::BOBOT_AWAL);
        }
    }

    public function test_every_component_has_a_unique_label(): void
    {
        $label = array_map(fn (KomponenPenilaian $komponen): string => $komponen->label(), KomponenPenilaian::cases());

        $this->assertCount(count(KomponenPenilaian::cases()), array_unique($label));
    }
}
