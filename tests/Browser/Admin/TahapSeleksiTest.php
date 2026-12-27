<?php

namespace Tests\Browser\Admin;

use App\Enums\NamaTahap;
use App\Enums\StatusTahap;
use App\Models\Program;
use App\Models\TahapSeleksi;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * PBI-13 Tahap Seleksi: admin mengaktifkan, mengatur urutan dan status, serta menghapus tahap seleksi pada program.
 *
 * Strategi pengujian (black-box, E2E):
 * - Partisi status tahap: maju (Belum aktif → Aktif → Selesai) diterima, mundur ditolak.
 * - Partisi penambahan: tahap yang belum ada bisa ditambahkan, tahap yang sudah ada tidak muncul lagi di pilihan.
 * - Kondisi batas urutan (1–10): 10 diterima, 11 ditolak, dan urutan yang sudah dipakai tahap lain ditolak.
 * - Partisi hapus: tahap Belum aktif bisa dihapus, tahap yang sudah berjalan tidak menampilkan tombol hapus.
 */
class TahapSeleksiTest extends DuskTestCase
{
    use DatabaseTruncation;

    private User $admin;

    private Program $program;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->program = Program::factory()->dibuka()->create(['judul' => 'Beasiswa Dusk Tahap']);
    }

    public function test_admin_dapat_menambah_tahap_di_urutan_bawaan(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin)
                ->visit($this->halamanTahap())
                ->assertSee('Belum ada tahap seleksi')
                ->select('nama_tahap', NamaTahap::Wawancara->value)
                ->press('Tambah tahap')
                ->waitForText('Tahap Wawancara ditambahkan. Ubah statusnya ke Aktif untuk mulai menilai.')
                ->assertSee('2. Wawancara')
                ->assertSelectMissingOption('nama_tahap', NamaTahap::Wawancara->value);
        });

        $this->assertDatabaseHas('tahap_seleksi', [
            'program_id' => $this->program->id,
            'nama_tahap' => NamaTahap::Wawancara->value,
            'urutan' => 2,
            'status' => StatusTahap::BelumMulai->value,
        ]);
    }

    public function test_status_tahap_dapat_maju_dari_belum_aktif_ke_aktif(): void
    {
        $tahap = TahapSeleksi::factory()->for($this->program)->create();

        $this->browse(function (Browser $browser) use ($tahap) {
            $browser->loginAs($this->admin)
                ->visit($this->halamanTahap())
                ->within($this->formUbah($tahap), function (Browser $form) {
                    $form->select('status', StatusTahap::Berjalan->value)->press('Simpan');
                })
                ->waitForText('Tahap Administrasi diperbarui menjadi Aktif.');
        });

        $this->assertSame(StatusTahap::Berjalan, $tahap->fresh()->status);
    }

    public function test_status_yang_lebih_rendah_tidak_dapat_dipilih_pada_tahap_selesai(): void
    {
        $tahap = TahapSeleksi::factory()->for($this->program)->selesai()->create();

        $this->browse(function (Browser $browser) use ($tahap) {
            $browser->loginAs($this->admin)
                ->visit($this->halamanTahap())
                ->assertScript($this->opsiNonaktif($tahap, StatusTahap::BelumMulai))
                ->assertScript($this->opsiNonaktif($tahap, StatusTahap::Berjalan))
                ->assertScript($this->opsiNonaktif($tahap, StatusTahap::Selesai), false);
        });
    }

    public function test_urutan_batas_atas_sepuluh_diterima(): void
    {
        $tahap = TahapSeleksi::factory()->for($this->program)->create();

        $this->browse(function (Browser $browser) use ($tahap) {
            $browser->loginAs($this->admin)
                ->visit($this->halamanTahap())
                ->within($this->formUbah($tahap), function (Browser $form) {
                    $form->type('urutan', '10')->press('Simpan');
                })
                ->waitForText('diperbarui menjadi Belum aktif')
                ->assertSee('10. Administrasi');
        });

        $this->assertSame(10, $tahap->fresh()->urutan);
    }

    public function test_urutan_di_atas_batas_ditolak_oleh_server(): void
    {
        $tahap = TahapSeleksi::factory()->for($this->program)->create();

        $this->browse(function (Browser $browser) use ($tahap) {
            $browser->loginAs($this->admin)
                ->visit($this->halamanTahap())
                // Remove the browser's own max="10" check so the server-side validation is what gets tested.
                ->script("document.getElementById('urutan-{$tahap->id}').removeAttribute('max');");

            $browser->within($this->formUbah($tahap), function (Browser $form) {
                $form->type('urutan', '11')->press('Simpan');
            })
                ->waitFor('#urutan-'.$tahap->id.'-error');
        });

        $this->assertSame(1, $tahap->fresh()->urutan);
    }

    public function test_urutan_yang_sudah_dipakai_tahap_lain_ditolak(): void
    {
        TahapSeleksi::factory()->for($this->program)->create();
        $wawancara = TahapSeleksi::factory()->for($this->program)->tahap(NamaTahap::Wawancara)->create();

        $this->browse(function (Browser $browser) use ($wawancara) {
            $browser->loginAs($this->admin)
                ->visit($this->halamanTahap())
                ->within($this->formUbah($wawancara), function (Browser $form) {
                    $form->type('urutan', '1')->press('Simpan');
                })
                ->waitForText('Urutan ini sudah dipakai tahap lain.');
        });

        $this->assertSame(2, $wawancara->fresh()->urutan);
    }

    public function test_tahap_belum_aktif_dapat_dihapus_dan_tahap_berjalan_tidak(): void
    {
        $belumAktif = TahapSeleksi::factory()->for($this->program)->create();
        $berjalan = TahapSeleksi::factory()->for($this->program)->tahap(NamaTahap::Wawancara)->berjalan()->create();

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin)
                ->visit($this->halamanTahap())
                ->assertMissing('button[aria-label="Hapus tahap Wawancara"]')
                ->click('button[aria-label="Hapus tahap Administrasi"]')
                ->waitForDialog()
                ->acceptDialog()
                ->waitForText('Tahap Administrasi berhasil dihapus.');
        });

        $this->assertModelMissing($belumAktif);
        $this->assertModelExists($berjalan);
    }

    private function halamanTahap(): string
    {
        return '/admin/program/'.$this->program->id.'/tahap';
    }

    /**
     * The update form shares its URL with the delete form, which is the one marked with data-confirm.
     */
    private function formUbah(TahapSeleksi $tahap): string
    {
        return 'form[action$="/admin/tahap/'.$tahap->id.'"]:not([data-confirm])';
    }

    private function opsiNonaktif(TahapSeleksi $tahap, StatusTahap $status): string
    {
        return "document.querySelector('#status-{$tahap->id} option[value=\"{$status->value}\"]').disabled";
    }
}
