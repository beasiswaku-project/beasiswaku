<?php

namespace Tests\Browser\Admin;

use App\Enums\StatusJadwal;
use App\Enums\StatusVerifikasi;
use App\Models\Dokumen;
use App\Models\JadwalWawancara;
use App\Models\Pendaftaran;
use App\Models\Persyaratan;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * PBI-15 Jadwal Wawancara: admin menjadwalkan, menjadwalkan ulang, dan membatalkan wawancara; mahasiswa melihat jadwalnya sendiri.
 *
 * Strategi pengujian (black-box, E2E):
 * - Partisi pendaftar: dokumen wajib valid dapat dijadwalkan; dokumen belum valid atau sudah punya jadwal aktif tidak.
 * - Kondisi batas tanggal: waktu setelah sekarang diterima, waktu yang sudah lewat ditolak.
 * - Partisi input wajib: lokasi atau tautan kosong ditolak.
 * - Perubahan status: jadwal dapat dijadwalkan ulang atau ditandai selesai; pembatalan menyimpan jadwal sebagai riwayat.
 * - Hak akses data: mahasiswa hanya melihat jadwal miliknya.
 */
class JadwalWawancaraTest extends DuskTestCase
{
    use DatabaseTruncation;

    private User $admin;

    private Program $program;

    private Pendaftaran $pendaftaran;

    private Dokumen $sktm;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->program = Program::factory()->dibuka()->create(['judul' => 'Beasiswa Dusk Wawancara']);
        Persyaratan::factory()->for($this->program)->dokumen('SKTM')->create();
        $this->pendaftaran = Pendaftaran::factory()->for($this->program)->dikirim()->create();
        $this->sktm = Dokumen::factory()->for($this->pendaftaran)->valid()->create(['jenis_dokumen' => 'SKTM']);
    }

    public function test_admin_dapat_menjadwalkan_wawancara(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin)
                ->visit($this->halamanPendaftaran())
                ->assertSee('Semua dokumen wajib sudah valid')
                ->within($this->formJadwal(), function (Browser $form) {
                    $this->isiTanggal($form, 'tanggal', now()->addDays(3)->setTime(9, 0)->format('Y-m-d\TH:i'));
                    $form->type('lokasi_atau_link', 'https://meet.example.com/dusk')->press('Jadwalkan');
                })
                ->waitForText('Wawancara dijadwalkan pada')
                ->assertSee('https://meet.example.com/dusk');
        });

        $jadwal = JadwalWawancara::query()->sole();
        $this->assertSame($this->pendaftaran->id, $jadwal->pendaftaran_id);
        $this->assertSame(StatusJadwal::Dijadwalkan, $jadwal->status);
    }

    public function test_tanggal_yang_sudah_lewat_ditolak(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin)
                ->visit($this->halamanPendaftaran())
                ->within($this->formJadwal(), function (Browser $form) {
                    $this->isiTanggal($form, 'tanggal', now()->subDay()->format('Y-m-d\TH:i'));
                    $form->type('lokasi_atau_link', 'Ruang rapat lt. 2')->press('Jadwalkan');
                })
                ->waitFor('#tanggal-error');
        });

        $this->assertSame(0, JadwalWawancara::query()->count());
    }

    public function test_lokasi_kosong_ditolak(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin)
                ->visit($this->halamanPendaftaran())
                ->within($this->formJadwal(), function (Browser $form) {
                    $this->isiTanggal($form, 'tanggal', now()->addDays(3)->format('Y-m-d\TH:i'));
                    $form->press('Jadwalkan');
                })
                ->waitFor('#lokasi_atau_link-error');
        });

        $this->assertSame(0, JadwalWawancara::query()->count());
    }

    public function test_pendaftar_dengan_dokumen_belum_valid_tidak_dapat_dijadwalkan(): void
    {
        $this->sktm->forceFill(['status_verifikasi' => StatusVerifikasi::Menunggu])->save();

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin)
                ->visit($this->halamanPendaftaran())
                ->assertSee('Wawancara dapat dijadwalkan setelah semua dokumen wajib valid.')
                ->assertMissing($this->formJadwal());
        });
    }

    public function test_pendaftar_yang_sudah_punya_jadwal_aktif_tidak_dapat_dijadwalkan_lagi(): void
    {
        JadwalWawancara::factory()->for($this->pendaftaran)->create();

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin)
                ->visit($this->halamanPendaftaran())
                ->assertPresent('button[aria-label="Jadwalkan ulang"]')
                ->assertMissing($this->formJadwal());
        });
    }

    public function test_admin_dapat_menjadwalkan_ulang_dan_menandai_selesai(): void
    {
        $jadwal = JadwalWawancara::factory()->for($this->pendaftaran)->create(['lokasi_atau_link' => 'Ruang lama']);

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin)
                ->visit($this->halamanPendaftaran())
                ->click('button[aria-label="Jadwalkan ulang"]')
                ->waitFor('#jadwal-dialog[open]')
                ->within('#jadwal-dialog', function (Browser $dialog) {
                    $dialog->type('#lokasi-ubah', 'Ruang baru lt. 3')
                        ->select('#status-jadwal', StatusJadwal::Selesai->value)
                        ->press('Simpan');
                })
                ->waitForText('Jadwal wawancara diperbarui.')
                ->assertSee('Ruang baru lt. 3');
        });

        $jadwal->refresh();
        $this->assertSame('Ruang baru lt. 3', $jadwal->lokasi_atau_link);
        $this->assertSame(StatusJadwal::Selesai, $jadwal->status);
    }

    public function test_admin_dapat_membatalkan_jadwal_dan_jadwal_tetap_tersimpan(): void
    {
        $jadwal = JadwalWawancara::factory()->for($this->pendaftaran)->create();

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin)
                ->visit($this->halamanPendaftaran())
                ->click('button[aria-label="Batalkan jadwal"]')
                ->waitForDialog()
                ->acceptDialog()
                ->waitForText('Jadwal wawancara dibatalkan.')
                ->assertMissing('button[aria-label="Jadwalkan ulang"]');
        });

        $this->assertModelExists($jadwal);
        $this->assertSame(StatusJadwal::Dibatalkan, $jadwal->fresh()->status);
    }

    public function test_mahasiswa_hanya_melihat_jadwal_miliknya(): void
    {
        JadwalWawancara::factory()->for($this->pendaftaran)->create(['lokasi_atau_link' => 'https://meet.example.com/milik-saya']);
        JadwalWawancara::factory()->create(['lokasi_atau_link' => 'https://meet.example.com/milik-orang-lain']);

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->pendaftaran->mahasiswa->user)
                ->visit('/mahasiswa/jadwal-wawancara')
                ->assertSee('Beasiswa Dusk Wawancara')
                ->assertSee('https://meet.example.com/milik-saya')
                ->assertDontSee('https://meet.example.com/milik-orang-lain');
        });
    }

    private function halamanPendaftaran(): string
    {
        return '/admin/pendaftaran/'.$this->pendaftaran->id;
    }

    private function formJadwal(): string
    {
        return 'form[action$="/admin/jadwal-wawancara"]';
    }

    /**
     * Typing into a datetime-local input depends on the browser's locale, so the value is set directly.
     */
    private function isiTanggal(Browser $browser, string $id, string $nilai): void
    {
        $browser->script("document.getElementById('{$id}').value = '{$nilai}';");
    }
}
