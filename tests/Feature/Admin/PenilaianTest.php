<?php

namespace Tests\Feature\Admin;

use App\Enums\KomponenPenilaian;
use App\Enums\NamaTahap;
use App\Enums\StatusVerifikasi;
use App\Models\Dokumen;
use App\Models\LogAktivitas;
use App\Models\Pendaftaran;
use App\Models\Penilaian;
use App\Models\Program;
use App\Models\TahapSeleksi;
use App\Models\User;
use App\Services\ScoringService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenilaianTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Program $program;

    private TahapSeleksi $administrasi;

    private Pendaftaran $pendaftaran;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->program = Program::factory()->dibuka()->create();
        $this->administrasi = TahapSeleksi::factory()->for($this->program)->berjalan()->create();
        $this->pendaftaran = Pendaftaran::factory()->for($this->program)->dikirim()->create();
    }

    public function test_admin_sees_the_score_breakdown(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.pendaftaran.penilaian.index', $this->pendaftaran))
            ->assertOk()
            ->assertSeeText('Rincian nilai')
            ->assertSeeText('Skor kebutuhan ekonomi')
            ->assertSeeText('Konfigurasi penilaian versi '.$this->program->konfigurasi->versi);
    }

    public function test_admin_can_score_a_component_and_the_ranking_is_recalculated(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.pendaftaran.penilaian.store', $this->pendaftaran), ['komponen' => 'prestasi', 'nilai' => '80', 'catatan' => 'Juara provinsi'])
            ->assertRedirect(route('admin.pendaftaran.penilaian.index', $this->pendaftaran))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('penilaian', [
            'pendaftaran_id' => $this->pendaftaran->id,
            'tahap_id' => $this->administrasi->id,
            'komponen' => 'prestasi',
            'nilai' => 80,
        ]);

        $this->pendaftaran->refresh();
        // SE 50 (income 500k per capita) × 0.40 + S_IPK 87.5 × 0.20 + prestasi 80 × 0.15.
        $this->assertSame('50.00', $this->pendaftaran->skor_ekonomi);
        $this->assertSame('49.50', $this->pendaftaran->nilai_akhir);
        $this->assertSame(1, $this->pendaftaran->peringkat);
        $this->assertDatabaseHas('log_aktivitas', ['user_id' => $this->admin->id, 'aksi' => 'penilaian.tambah', 'entitas' => 'penilaian']);
    }

    public function test_scores_outside_the_range_are_rejected(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.pendaftaran.penilaian.store', $this->pendaftaran), ['komponen' => 'esai', 'nilai' => '100,5'])
            ->assertSessionHasErrors('nilai');

        $this->assertDatabaseCount('penilaian', 0);
    }

    public function test_a_component_cannot_be_scored_before_its_stage_is_active(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.pendaftaran.penilaian.store', $this->pendaftaran), ['komponen' => 'wawancara', 'nilai' => '80'])
            ->assertSessionHasErrors('komponen');

        TahapSeleksi::factory()->for($this->program)->tahap(NamaTahap::Wawancara)->create();

        $this->actingAs($this->admin)
            ->post(route('admin.pendaftaran.penilaian.store', $this->pendaftaran), ['komponen' => 'wawancara', 'nilai' => '80'])
            ->assertSessionHasErrors('komponen');

        $this->assertDatabaseCount('penilaian', 0);
    }

    public function test_a_component_is_scored_only_once(): void
    {
        $this->nilai(KomponenPenilaian::Esai, 70);

        $this->actingAs($this->admin)
            ->post(route('admin.pendaftaran.penilaian.store', $this->pendaftaran), ['komponen' => 'esai', 'nilai' => '90'])
            ->assertSessionHasErrors('komponen');
    }

    public function test_admin_can_revise_a_score_and_the_change_is_logged(): void
    {
        $penilaian = $this->nilai(KomponenPenilaian::Esai, 70);

        $this->actingAs($this->admin)
            ->put(route('admin.penilaian.update', $penilaian), ['nilai' => '85,5'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertSame(85.5, $penilaian->refresh()->nilai);

        $log = LogAktivitas::query()->where('aksi', 'penilaian.revisi')->sole();
        $this->assertSame(70, (int) $log->data_lama['nilai']);
        $this->assertSame(85.5, $log->data_baru['nilai']);
        $this->assertNotNull($this->pendaftaran->refresh()->nilai_akhir);
    }

    public function test_deleting_a_score_requires_a_reason_and_is_soft(): void
    {
        $penilaian = $this->nilai(KomponenPenilaian::Prestasi, 70);

        $this->actingAs($this->admin)
            ->delete(route('admin.penilaian.destroy', $penilaian), ['alasan_hapus' => ''])
            ->assertSessionHasErrors('alasan_hapus');

        $this->actingAs($this->admin)
            ->delete(route('admin.penilaian.destroy', $penilaian), ['alasan_hapus' => 'Salah pendaftar'])
            ->assertSessionHas('success');

        $this->assertSoftDeleted($penilaian);
        $this->assertSame('Salah pendaftar', $penilaian->refresh()->alasan_hapus);
        $this->assertDatabaseHas('log_aktivitas', ['aksi' => 'penilaian.hapus', 'alasan' => 'Salah pendaftar']);
    }

    public function test_ties_are_broken_by_economic_score_then_submission_time(): void
    {
        // Every applicant ends with NA 37.50; B through a higher SE with a lower GPA.
        $lebihAwal = Pendaftaran::factory()->for($this->program)->dikirim()->create(['tgl_kirim' => now()->subWeek()]);
        $skorEkonomiLebihTinggi = Pendaftaran::factory()->for($this->program)->dikirim()->create([
            'snapshot_ekonomi' => ['penghasilan_ortu' => 2_000_000, 'jml_tanggungan' => 4, 'punya_kipk' => true, 'ipk_terakhir' => 1.5],
        ]);
        Dokumen::factory()->for($skorEkonomiLebihTinggi)->create(['jenis_dokumen' => Dokumen::BUKTI_KIPK]);

        app(ScoringService::class)->hitungUlang($this->program);

        $this->assertSame('37.50', $this->pendaftaran->refresh()->nilai_akhir);
        $this->assertSame('37.50', $skorEkonomiLebihTinggi->refresh()->nilai_akhir);
        $this->assertSame(1, $skorEkonomiLebihTinggi->peringkat);
        $this->assertSame(2, $lebihAwal->refresh()->peringkat);
        $this->assertSame(3, $this->pendaftaran->peringkat);
    }

    public function test_closing_the_administrative_stage_locks_the_economic_score(): void
    {
        $pendaftaran = Pendaftaran::factory()->for($this->program)->dikirim()->create([
            'snapshot_ekonomi' => ['penghasilan_ortu' => 2_000_000, 'jml_tanggungan' => 4, 'punya_kipk' => true, 'ipk_terakhir' => 3.5],
        ]);
        $bukti = Dokumen::factory()->for($pendaftaran)->create(['jenis_dokumen' => Dokumen::BUKTI_KIPK]);

        $this->nilai(KomponenPenilaian::Prestasi, 70);
        $this->assertSame('75.00', $pendaftaran->refresh()->skor_ekonomi);

        $this->actingAs($this->admin)
            ->put(route('admin.tahap.update', $this->administrasi), ['urutan' => 1, 'status' => 'selesai'])
            ->assertSessionHasNoErrors();

        $this->assertSame('50.00', $pendaftaran->refresh()->skor_ekonomi);

        $this->actingAs($this->admin)
            ->patch(route('admin.dokumen.verifikasi', $bukti), ['status_verifikasi' => StatusVerifikasi::Valid->value]);

        $this->assertSame('50.00', $pendaftaran->refresh()->skor_ekonomi);
    }

    public function test_verifying_an_assistance_proof_updates_the_provisional_score(): void
    {
        $pendaftaran = Pendaftaran::factory()->for($this->program)->dikirim()->create([
            'snapshot_ekonomi' => ['penghasilan_ortu' => 2_000_000, 'jml_tanggungan' => 4, 'punya_kipk' => true, 'ipk_terakhir' => 3.5],
        ]);
        $bukti = Dokumen::factory()->for($pendaftaran)->create(['jenis_dokumen' => Dokumen::BUKTI_KIPK]);

        $this->actingAs($this->admin)
            ->patch(route('admin.dokumen.verifikasi', $bukti), ['status_verifikasi' => 'tidak_valid', 'catatan_admin' => 'Kartu tidak terbaca']);

        $this->assertSame('50.00', $pendaftaran->refresh()->skor_ekonomi);
    }

    public function test_admin_sees_the_program_ranking(): void
    {
        $this->nilai(KomponenPenilaian::Prestasi, 70);

        $this->actingAs($this->admin)
            ->get(route('admin.program.peringkat', $this->program))
            ->assertOk()
            ->assertSeeText('Peringkat pendaftar')
            ->assertSeeText($this->pendaftaran->mahasiswa->user->nama);
    }

    public function test_students_cannot_score(): void
    {
        $this->actingAs($this->pendaftaran->mahasiswa->user)
            ->post(route('admin.pendaftaran.penilaian.store', $this->pendaftaran), ['komponen' => 'prestasi', 'nilai' => '100'])
            ->assertForbidden();
    }

    private function nilai(KomponenPenilaian $komponen, int $nilai): Penilaian
    {
        $this->actingAs($this->admin)
            ->post(route('admin.pendaftaran.penilaian.store', $this->pendaftaran), ['komponen' => $komponen->value, 'nilai' => (string) $nilai])
            ->assertSessionHasNoErrors();

        return Penilaian::query()->where('komponen', $komponen)->sole();
    }
}
