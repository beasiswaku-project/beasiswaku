<?php

namespace Tests\Unit;

use App\Enums\StatusVerifikasi;
use App\Models\Dokumen;
use App\Models\KonfigurasiPenilaian;
use App\Models\Pendaftaran;
use App\Services\ScoringService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ScoringServiceTest extends TestCase
{
    private ScoringService $scoring;

    private KonfigurasiPenilaian $konfigurasi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->scoring = new ScoringService;
        $this->konfigurasi = new KonfigurasiPenilaian;
    }

    /**
     * @return array<string, array{float, int, int}>
     */
    public static function penghasilanProvider(): array
    {
        return [
            'tepat di batas terendah' => [2_000_000, 4, 100],
            'di atas batas terendah' => [2_000_004, 4, 80],
            'tanggungan nol dihitung satu' => [900_000, 0, 80],
            'batas tertinggi' => [3_000_000, 1, 20],
            'di atas batas tertinggi' => [3_000_001, 1, 0],
        ];
    }

    #[DataProvider('penghasilanProvider')]
    public function test_income_is_scored_per_capita_with_the_brackets(float $penghasilan, int $tanggungan, int $skor): void
    {
        $this->assertSame($skor, $this->scoring->skorPenghasilan($penghasilan, $tanggungan, $this->konfigurasi));
    }

    /**
     * The worked example in Tabel 4.16 of the proposal.
     */
    public function test_it_reproduces_the_proposal_example(): void
    {
        $seA = $this->scoring->skorEkonomi($this->scoring->skorPenghasilan(6_000_000, 4, $this->konfigurasi), 0, 0, $this->konfigurasi);
        $seB = $this->scoring->skorEkonomi($this->scoring->skorPenghasilan(1_800_000, 5, $this->konfigurasi), 100, 100, $this->konfigurasi);

        $this->assertSame(30.0, $seA);
        $this->assertSame(100.0, $seB);

        $this->assertSame(65.75, $this->scoring->nilaiAkhir([
            'ekonomi' => $seA, 'ipk' => $this->scoring->skorIpk(3.80), 'prestasi' => 90, 'esai' => 85, 'wawancara' => 85,
        ], $this->konfigurasi));

        $this->assertSame(85.0, $this->scoring->nilaiAkhir([
            'ekonomi' => $seB, 'ipk' => $this->scoring->skorIpk(3.30), 'prestasi' => 60, 'esai' => 75, 'wawancara' => 80,
        ], $this->konfigurasi));
    }

    public function test_missing_components_count_as_zero(): void
    {
        $this->assertSame(36.0, $this->scoring->nilaiAkhir([
            'ekonomi' => 50, 'ipk' => 80, 'prestasi' => null, 'esai' => null, 'wawancara' => null,
        ], $this->konfigurasi));
    }

    public function test_a_newer_version_uses_its_own_weights(): void
    {
        $konfigurasi = new KonfigurasiPenilaian;
        $konfigurasi->bobot = ['ekonomi' => 0.5, 'ipk' => 0.5, 'prestasi' => 0, 'esai' => 0, 'wawancara' => 0];

        $this->assertSame(65.0, $this->scoring->nilaiAkhir([
            'ekonomi' => 50, 'ipk' => 80, 'prestasi' => 100, 'esai' => 100, 'wawancara' => 100,
        ], $konfigurasi));
    }

    public function test_a_pending_assistance_proof_counts_until_the_score_is_final(): void
    {
        $pendaftaran = $this->pendaftaranKipk(StatusVerifikasi::Menunggu);

        $this->assertSame(75.0, $this->scoring->skorEkonomiPendaftaran($pendaftaran, $this->konfigurasi));
        $this->assertSame(50.0, $this->scoring->skorEkonomiPendaftaran($pendaftaran, $this->konfigurasi, final: true));
    }

    public function test_a_rejected_assistance_proof_does_not_count(): void
    {
        $pendaftaran = $this->pendaftaranKipk(StatusVerifikasi::TidakValid);

        $this->assertSame(50.0, $this->scoring->skorEkonomiPendaftaran($pendaftaran, $this->konfigurasi));
    }

    public function test_dtsen_above_the_decile_limit_does_not_count(): void
    {
        $pendaftaran = new Pendaftaran;
        $pendaftaran->snapshot_ekonomi = ['penghasilan_ortu' => 2_000_000, 'jml_tanggungan' => 4, 'terdaftar_dtsen' => true, 'desil_dtsen' => 5];
        $dokumen = new Dokumen;
        $dokumen->forceFill(['jenis_dokumen' => Dokumen::BUKTI_DTSEN, 'status_verifikasi' => StatusVerifikasi::Valid]);
        $pendaftaran->setRelation('dokumen', collect([$dokumen]));

        $this->assertSame(50.0, $this->scoring->skorEkonomiPendaftaran($pendaftaran, $this->konfigurasi, final: true));
    }

    private function pendaftaranKipk(StatusVerifikasi $status): Pendaftaran
    {
        $pendaftaran = new Pendaftaran;
        $pendaftaran->snapshot_ekonomi = ['penghasilan_ortu' => 2_000_000, 'jml_tanggungan' => 4, 'punya_kipk' => true, 'skor_prioritas_wilayah' => 0];

        $dokumen = new Dokumen;
        $dokumen->forceFill(['jenis_dokumen' => Dokumen::BUKTI_KIPK, 'status_verifikasi' => $status]);
        $pendaftaran->setRelation('dokumen', collect([$dokumen]));

        return $pendaftaran;
    }
}
