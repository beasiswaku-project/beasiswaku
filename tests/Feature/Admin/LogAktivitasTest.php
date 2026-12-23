<?php

namespace Tests\Feature\Admin;

use App\Models\Dokumen;
use App\Models\LogAktivitas;
use App\Models\Mahasiswa;
use App\Models\Pendaftaran;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;
use Tests\TestCase;

class LogAktivitasTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create(['nama' => 'Admin Utama']);
    }

    /**
     * @param  array<string, mixed>|null  $dataLama
     * @param  array<string, mixed>|null  $dataBaru
     */
    private function catat(User $pelaku, string $aksi, ?array $dataLama = null, ?array $dataBaru = null, ?string $alasan = null): LogAktivitas
    {
        return LogAktivitas::catat($pelaku, $aksi, Program::factory()->create(), $dataLama, $dataBaru, $alasan);
    }

    public function test_admin_sees_who_did_what_with_the_values_before_and_after(): void
    {
        $this->catat($this->admin, 'program.ubah_status', ['status' => 'draft'], ['status' => 'dibuka'], 'Dibuka sesuai jadwal.');

        $this->actingAs($this->admin)
            ->get(route('admin.log-aktivitas.index'))
            ->assertOk()
            ->assertSeeText('Admin Utama')
            ->assertSeeText('Ubah status program')
            ->assertSeeText('draft')
            ->assertSeeText('dibuka')
            ->assertSeeText('Dibuka sesuai jadwal.');
    }

    public function test_log_can_be_filtered_by_actor(): void
    {
        $adminLain = User::factory()->admin()->create();
        $this->catat($this->admin, 'penilaian.tambah', alasan: 'Catatan admin utama');
        $this->catat($adminLain, 'penilaian.tambah', alasan: 'Catatan admin lain');

        $this->actingAs($this->admin)
            ->get(route('admin.log-aktivitas.index', ['pelaku' => $adminLain->id]))
            ->assertOk()
            ->assertSeeText('Catatan admin lain')
            ->assertDontSeeText('Catatan admin utama');
    }

    public function test_log_can_be_filtered_by_action(): void
    {
        $this->catat($this->admin, 'penilaian.revisi', alasan: 'Nilai direvisi');
        $this->catat($this->admin, 'penerima.hapus', alasan: 'Salah input');

        $this->actingAs($this->admin)
            ->get(route('admin.log-aktivitas.index', ['aksi' => 'penerima.hapus']))
            ->assertOk()
            ->assertSeeText('Salah input')
            ->assertDontSeeText('Nilai direvisi');
    }

    public function test_log_can_be_filtered_by_date_range(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 1));
        $this->catat($this->admin, 'penilaian.tambah', alasan: 'Awal Desember');
        $this->travelTo(now()->setDate(2026, 12, 10));
        $this->catat($this->admin, 'penilaian.tambah', alasan: 'Pertengahan Desember');

        $this->actingAs($this->admin)
            ->get(route('admin.log-aktivitas.index', ['dari' => '2026-12-05', 'sampai' => '2026-12-31']))
            ->assertOk()
            ->assertSeeText('Pertengahan Desember')
            ->assertDontSeeText('Awal Desember');
    }

    public function test_invalid_date_filter_is_ignored(): void
    {
        $this->catat($this->admin, 'penilaian.tambah', alasan: 'Tetap tampil');

        $this->actingAs($this->admin)
            ->get(route('admin.log-aktivitas.index', ['dari' => '2026-02-31', 'sampai' => 'bukan-tanggal']))
            ->assertOk()
            ->assertSeeText('Tetap tampil');
    }

    public function test_log_entries_cannot_be_changed_or_deleted(): void
    {
        $log = $this->catat($this->admin, 'penilaian.tambah');

        try {
            $log->aksi = 'penilaian.hapus';
            $log->save();
            $this->fail('Log aktivitas seharusnya tidak dapat diubah.');
        } catch (LogicException) {
        }

        try {
            $log->delete();
            $this->fail('Log aktivitas seharusnya tidak dapat dihapus.');
        } catch (LogicException) {
        }

        $this->assertDatabaseHas('log_aktivitas', ['id' => $log->id, 'aksi' => 'penilaian.tambah']);
    }

    public function test_student_cannot_view_the_log(): void
    {
        $mahasiswa = User::factory()->create();

        $this->actingAs($mahasiswa)
            ->get(route('admin.log-aktivitas.index'))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.log-aktivitas.index'))
            ->assertRedirect(route('login'));
    }

    public function test_changing_a_program_status_is_logged(): void
    {
        $program = Program::factory()->create(['deadline' => today()->addWeek()]);

        $this->actingAs($this->admin)
            ->patch(route('admin.program.status', $program), ['status' => 'dibuka', 'tanpa_syarat' => '1'])
            ->assertSessionHasNoErrors();

        $log = LogAktivitas::query()->where('aksi', 'program.ubah_status')->sole();
        $this->assertSame($this->admin->id, $log->user_id);
        $this->assertSame($program->id, $log->entitas_id);
        $this->assertSame(['status' => 'draft'], $log->data_lama);
        $this->assertSame(['status' => 'dibuka'], $log->data_baru);
    }

    public function test_changing_a_registration_status_is_logged(): void
    {
        $pendaftaran = Pendaftaran::factory()->dikirim()->create();
        $statusLama = $pendaftaran->status->value;

        $this->actingAs($this->admin)
            ->patch(route('admin.pendaftaran.status', $pendaftaran), ['status' => 'verifikasi'])
            ->assertSessionHasNoErrors();

        $log = LogAktivitas::query()->where('aksi', 'pendaftaran.ubah_status')->sole();
        $this->assertSame($pendaftaran->id, $log->entitas_id);
        $this->assertSame(['status' => $statusLama], $log->data_lama);
        $this->assertSame(['status' => 'verifikasi'], $log->data_baru);
    }

    public function test_verifying_a_document_is_logged(): void
    {
        $dokumen = Dokumen::factory()->for(Pendaftaran::factory()->dikirim())->create(['jenis_dokumen' => 'SKTM']);

        $this->actingAs($this->admin)
            ->patch(route('admin.dokumen.verifikasi', $dokumen), ['status_verifikasi' => 'tidak_valid', 'catatan_admin' => 'Foto buram.'])
            ->assertSessionHasNoErrors();

        $log = LogAktivitas::query()->where('aksi', 'dokumen.verifikasi')->sole();
        $this->assertSame($dokumen->id, $log->entitas_id);
        $this->assertSame('menunggu', $log->data_lama['status_verifikasi']);
        $this->assertSame('tidak_valid', $log->data_baru['status_verifikasi']);
        $this->assertSame('Foto buram.', $log->data_baru['catatan_admin']);
    }

    public function test_deactivating_an_account_is_logged(): void
    {
        $profil = Mahasiswa::factory()->create();

        $this->actingAs($this->admin)
            ->patch(route('admin.profil.nonaktif', $profil))
            ->assertSessionHas('success');

        $log = LogAktivitas::query()->where('aksi', 'akun.nonaktif')->sole();
        $this->assertSame('users', $log->entitas);
        $this->assertSame($profil->user_id, $log->entitas_id);
        $this->assertSame(['is_active' => false], $log->data_baru);
    }
}
