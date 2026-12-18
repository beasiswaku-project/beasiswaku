<?php

namespace Tests\Browser\Admin;

use App\Models\Kategori;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * UAT-007: admin mengelola kategori beasiswa lewat dialog tambah, ubah, dan hapus.
 */
class DataMasterTest extends DuskTestCase
{
    use DatabaseTruncation;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_dapat_menambah_kategori(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin)
                ->visit('/admin/kategori')
                ->press('Tambah kategori')
                ->whenAvailable('#kategori-dialog', function (Browser $dialog) {
                    $dialog->type('nama_kategori', 'Beasiswa Prestasi Dusk')
                        ->type('deskripsi', 'Kategori untuk mahasiswa berprestasi.')
                        ->press('Simpan');
                })
                ->waitForText('berhasil')
                ->assertSee('Beasiswa Prestasi Dusk');
        });

        $this->assertDatabaseHas('kategori', ['nama_kategori' => 'Beasiswa Prestasi Dusk']);
    }

    public function test_nama_kategori_duplikat_ditolak(): void
    {
        Kategori::factory()->create(['nama_kategori' => 'Ekonomi']);

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin)
                ->visit('/admin/kategori')
                ->press('Tambah kategori')
                ->whenAvailable('#kategori-dialog', function (Browser $dialog) {
                    $dialog->type('nama_kategori', 'Ekonomi')
                        ->press('Simpan')
                        ->waitForText('sudah terdaftar');
                });
        });

        $this->assertSame(1, Kategori::where('nama_kategori', 'Ekonomi')->count());
    }

    public function test_admin_dapat_menghapus_kategori_yang_tidak_dipakai(): void
    {
        $kategori = Kategori::factory()->create(['nama_kategori' => 'Kategori Sementara']);

        $this->browse(function (Browser $browser) use ($kategori) {
            $browser->loginAs($this->admin)
                ->visit('/admin/kategori')
                ->click('button[aria-label="Hapus '.$kategori->nama_kategori.'"]')
                ->acceptDialog()
                ->waitForText('berhasil dihapus')
                ->assertMissing('button[aria-label="Hapus Kategori Sementara"]');
        });

        $this->assertModelMissing($kategori);
    }

    public function test_kategori_yang_dipakai_program_tidak_dapat_dihapus(): void
    {
        $kategori = Kategori::factory()->create(['nama_kategori' => 'Kategori Terpakai']);
        Program::factory()->for($kategori)->create();

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin)
                ->visit('/admin/kategori')
                ->assertSee('Kategori Terpakai')
                ->assertMissing('button[aria-label="Hapus Kategori Terpakai"]');
        });
    }
}
