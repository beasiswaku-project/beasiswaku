<?php

namespace Tests\Browser\Admin;

use App\Enums\StatusModerasi;
use App\Models\Testimoni;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * UAT-033 dan UAT-035: pengumuman tampil di halaman publik dan testimoni tampil setelah dimoderasi.
 */
class KontenTest extends DuskTestCase
{
    use DatabaseTruncation;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    public function test_pengumuman_umum_yang_sudah_terbit_tampil_di_halaman_publik(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin)
                ->visit('/admin/pengumuman')
                ->press('Tulis pengumuman')
                ->whenAvailable('#pengumuman-dialog', function (Browser $dialog) {
                    $dialog->type('judul', 'Pembukaan Beasiswa Dusk')
                        ->type('isi', 'Pendaftaran beasiswa semester genap telah dibuka.')
                        ->script("document.querySelector('#pengumuman-dialog [name=tgl_terbit]').value = '".today()->subDay()->toDateString()."';");

                    $dialog->press('Simpan');
                })
                ->waitForText('berhasil disimpan')
                ->logout()
                ->visit('/pengumuman')
                ->assertSee('Pembukaan Beasiswa Dusk');
        });
    }

    public function test_testimoni_baru_tampil_di_halaman_publik_setelah_disetujui(): void
    {
        $testimoni = Testimoni::factory()->create([
            'isi' => 'Beasiswa ini sangat membantu saya fokus kuliah tanpa memikirkan biaya.',
        ]);

        $this->browse(function (Browser $browser) {
            $browser->visit('/testimoni')
                ->assertDontSee('sangat membantu saya fokus kuliah')
                ->loginAs($this->admin)
                ->visit('/admin/testimoni')
                ->press('Setujui')
                ->waitForText('Testimoni ditandai')
                ->logout()
                ->visit('/testimoni')
                ->assertSee('sangat membantu saya fokus kuliah');
        });

        $this->assertSame(StatusModerasi::Disetujui, $testimoni->fresh()->status_moderasi);
    }
}
