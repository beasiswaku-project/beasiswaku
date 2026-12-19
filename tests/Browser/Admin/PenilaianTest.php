<?php

namespace Tests\Browser\Admin;

use App\Enums\KomponenPenilaian;
use App\Models\Pendaftaran;
use App\Models\Penilaian;
use App\Models\Program;
use App\Models\TahapSeleksi;
use App\Models\User;
use App\Services\ScoringService;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Laravel\Dusk\Browser;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\DuskTestCase;

/**
 * PBI-14 Penilaian: admin menginput, merevisi, dan menghapus nilai komponen, lalu peringkat dihitung ulang.
 *
 * Strategi pengujian (black-box, E2E):
 * - Partisi nilai valid: angka 0–100 dengan maksimal dua desimal, koma diterima sebagai pemisah desimal.
 * - Partisi nilai tidak valid: negatif, di atas 100, lebih dari dua desimal, dan bukan angka.
 * - Kondisi batas: 0 dan 100 diterima, -1 dan 100,01 ditolak.
 * - Partisi tahap: nilai hanya dapat diinput saat tahap komponennya aktif (wawancara ditolak saat tahap wawancara belum aktif).
 * - Revisi mengubah nilai; penghapusan wajib disertai alasan.
 * - Peringkat disusun dari nilai akhir tertinggi.
 */
class PenilaianTest extends DuskTestCase
{
    use DatabaseTruncation;

    private User $admin;

    private Program $program;

    private Pendaftaran $pendaftaran;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->program = Program::factory()->dibuka()->create(['judul' => 'Beasiswa Dusk Penilaian']);
        TahapSeleksi::factory()->for($this->program)->berjalan()->create();
        $this->pendaftaran = Pendaftaran::factory()->for($this->program)->dikirim()->create();
    }

    /**
     * @return array<string, array{string, float}>
     */
    public static function nilaiValid(): array
    {
        return [
            'batas bawah 0' => ['0', 0.0],
            'batas atas 100' => ['100', 100.0],
            'desimal dengan koma' => ['85,5', 85.5],
        ];
    }

    #[DataProvider('nilaiValid')]
    public function test_nilai_valid_disimpan_dan_peringkat_dihitung_ulang(string $input, float $tersimpan): void
    {
        $this->browse(function (Browser $browser) use ($input) {
            $browser->loginAs($this->admin)
                ->visit($this->halamanPenilaian())
                ->select('komponen', KomponenPenilaian::Prestasi->value)
                ->type('nilai', $input)
                ->press('Simpan nilai')
                ->waitForText('berhasil disimpan. Peringkat sudah dihitung ulang.');
        });

        $penilaian = Penilaian::query()->sole();
        $this->assertSame($tersimpan, (float) $penilaian->nilai);
        $this->assertSame(1, $this->pendaftaran->fresh()->peringkat);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function nilaiTidakValid(): array
    {
        return [
            'negatif (batas bawah - 1)' => ['-1'],
            'di atas 100 (batas atas + 0,01)' => ['100,01'],
            'lebih dari dua desimal' => ['80,123'],
            'bukan angka' => ['delapan puluh'],
        ];
    }

    #[DataProvider('nilaiTidakValid')]
    public function test_nilai_tidak_valid_ditolak(string $input): void
    {
        $this->browse(function (Browser $browser) use ($input) {
            $browser->loginAs($this->admin)
                ->visit($this->halamanPenilaian())
                ->select('komponen', KomponenPenilaian::Esai->value)
                ->type('nilai', $input)
                ->press('Simpan nilai')
                ->waitFor('#nilai-error');
        });

        $this->assertSame(0, Penilaian::query()->count());
    }

    public function test_nilai_wawancara_ditolak_saat_tahap_wawancara_belum_aktif(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin)
                ->visit($this->halamanPenilaian())
                ->select('komponen', KomponenPenilaian::Wawancara->value)
                ->type('nilai', '80')
                ->press('Simpan nilai')
                ->waitFor('#komponen-error')
                ->assertSeeIn('#komponen-error', 'belum aktif');
        });

        $this->assertSame(0, Penilaian::query()->count());
    }

    public function test_admin_dapat_merevisi_nilai(): void
    {
        $this->nilaiPrestasi(70);

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin)
                ->visit($this->halamanPenilaian())
                ->click('button[aria-label="Revisi nilai Prestasi/organisasi"]')
                ->waitFor('#penilaian-dialog[open]')
                ->within('#penilaian-dialog', function (Browser $dialog) {
                    $dialog->type('#nilai-revisi', '90')->press('Simpan revisi');
                })
                ->waitForText('berhasil direvisi. Peringkat sudah dihitung ulang.');
        });

        $this->assertSame(90.0, (float) Penilaian::query()->sole()->nilai);
    }

    public function test_hapus_nilai_wajib_disertai_alasan(): void
    {
        $penilaian = $this->nilaiPrestasi(70);

        $this->browse(function (Browser $browser) use ($penilaian) {
            $browser->loginAs($this->admin)
                ->visit($this->halamanPenilaian())
                ->click('button[aria-label="Hapus nilai Prestasi/organisasi"]')
                ->waitFor('#hapus-penilaian-dialog[open]')
                ->within('#hapus-penilaian-dialog', function (Browser $dialog) {
                    $dialog->press('Hapus nilai');
                })
                ->waitFor('#alasan_hapus-error');

            $this->assertModelExists($penilaian);

            $browser->waitFor('#hapus-penilaian-dialog[open]')
                ->within('#hapus-penilaian-dialog', function (Browser $dialog) {
                    $dialog->type('alasan_hapus', 'Salah input komponen.')->press('Hapus nilai');
                })
                ->waitForText('dihapus. Peringkat sudah dihitung ulang.');
        });

        $this->assertSoftDeleted($penilaian);
    }

    public function test_peringkat_disusun_dari_nilai_akhir_tertinggi(): void
    {
        // Rp20.000.000 ÷ 4 = Rp5.000.000 per capita scores 0 on income, so this applicant ranks below
        // the default applicant (Rp500.000 per capita, income score 100).
        $mampu = Pendaftaran::factory()->for($this->program)->dikirim()->create([
            'snapshot_ekonomi' => ['penghasilan_ortu' => 20_000_000, 'jml_tanggungan' => 4, 'ipk_terakhir' => 3.5],
        ]);
        app(ScoringService::class)->hitungUlang($this->program);

        $this->browse(function (Browser $browser) use ($mampu) {
            $browser->loginAs($this->admin)
                ->visit('/admin/program/'.$this->program->id.'/peringkat')
                ->assertSee('Peringkat pendaftar')
                ->assertSeeIn('tbody tr:nth-child(1)', $this->pendaftaran->mahasiswa->user->nama)
                ->assertSeeIn('tbody tr:nth-child(2)', $mampu->mahasiswa->user->nama);
        });

        $this->assertSame(1, $this->pendaftaran->fresh()->peringkat);
        $this->assertSame(2, $mampu->fresh()->peringkat);
    }

    private function halamanPenilaian(): string
    {
        return '/admin/pendaftaran/'.$this->pendaftaran->id.'/penilaian';
    }

    private function nilaiPrestasi(int $nilai): Penilaian
    {
        return Penilaian::factory()
            ->for($this->pendaftaran)
            ->for($this->program->tahapSeleksi()->sole(), 'tahap')
            ->create(['komponen' => KomponenPenilaian::Prestasi, 'nilai' => $nilai]);
    }
}
