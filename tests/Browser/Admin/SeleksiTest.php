<?php

namespace Tests\Browser\Admin;

use App\Enums\StatusPendaftaran;
use App\Enums\StatusProgram;
use App\Enums\StatusVerifikasi;
use App\Models\Dokumen;
use App\Models\Pendaftaran;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * UAT-015, UAT-023, UAT-025: admin membuka program, memverifikasi dokumen, dan memproses status pendaftaran.
 */
class SeleksiTest extends DuskTestCase
{
    use DatabaseTruncation;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_dapat_membuka_program_draf(): void
    {
        $program = Program::factory()->create([
            'judul' => 'Beasiswa Dusk Draf',
            'deadline' => today()->addMonth(),
        ]);

        $this->browse(function (Browser $browser) use ($program) {
            $browser->loginAs($this->admin)
                ->visit('/admin/program/'.$program->id)
                ->select('status', StatusProgram::Dibuka->value)
                ->check('tanpa_syarat')
                ->press('Simpan status')
                ->waitForText('Status program diubah menjadi Dibuka');
        });

        $this->assertSame(StatusProgram::Dibuka, $program->fresh()->status);
    }

    public function test_dokumen_tidak_valid_wajib_disertai_catatan(): void
    {
        $dokumen = $this->dokumenMenunggu();

        $this->browse(function (Browser $browser) use ($dokumen) {
            $browser->loginAs($this->admin)
                ->visit('/admin/pendaftaran/'.$dokumen->pendaftaran_id)
                ->within('form[action$="/admin/dokumen/'.$dokumen->id.'/verifikasi"]', function (Browser $form) {
                    $form->select('status_verifikasi', StatusVerifikasi::TidakValid->value)->press('Simpan');
                })
                ->waitForText('Tuliskan alasan penolakan');
        });

        $this->assertSame(StatusVerifikasi::Menunggu, $dokumen->fresh()->status_verifikasi);
    }

    public function test_admin_dapat_memvalidasi_dokumen(): void
    {
        $dokumen = $this->dokumenMenunggu();

        $this->browse(function (Browser $browser) use ($dokumen) {
            $browser->loginAs($this->admin)
                ->visit('/admin/pendaftaran/'.$dokumen->pendaftaran_id)
                ->within('form[action$="/admin/dokumen/'.$dokumen->id.'/verifikasi"]', function (Browser $form) {
                    $form->select('status_verifikasi', StatusVerifikasi::Valid->value)->press('Simpan');
                })
                ->waitForText('ditandai Valid')
                ->assertSelected('#status-'.$dokumen->id, StatusVerifikasi::Valid->value);
        });

        $this->assertSame(StatusVerifikasi::Valid, $dokumen->fresh()->status_verifikasi);
    }

    public function test_status_pendaftaran_tidak_dapat_melompati_tahap(): void
    {
        $pendaftaran = Pendaftaran::factory()->dikirim()->create();

        $this->browse(function (Browser $browser) use ($pendaftaran) {
            $browser->loginAs($this->admin)
                ->visit('/admin/pendaftaran/'.$pendaftaran->id)
                ->within('form[action$="/admin/pendaftaran/'.$pendaftaran->id.'/status"]', function (Browser $form) {
                    $form->assertSelectMissingOption('status', StatusPendaftaran::Lolos->value)
                        ->select('status', StatusPendaftaran::Verifikasi->value)
                        ->press('Simpan status');
                })
                ->waitForText('Status pendaftaran diubah menjadi');
        });

        $this->assertSame(StatusPendaftaran::Verifikasi, $pendaftaran->fresh()->status);
    }

    /**
     * A submitted registration with one document waiting for verification.
     */
    private function dokumenMenunggu(): Dokumen
    {
        $pendaftaran = Pendaftaran::factory()->dikirim()->create();

        return Dokumen::factory()->for($pendaftaran)->create(['jenis_dokumen' => 'Kartu Tanda Mahasiswa (KTM)']);
    }
}
