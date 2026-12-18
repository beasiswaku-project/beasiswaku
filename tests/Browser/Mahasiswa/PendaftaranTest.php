<?php

namespace Tests\Browser\Mahasiswa;

use App\Enums\StatusPendaftaran;
use App\Models\Mahasiswa;
use App\Models\Pendaftaran;
use App\Models\Persyaratan;
use App\Models\Program;
use App\Models\RiwayatPendidikan;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * UAT-017 s.d. UAT-022: mahasiswa mencari beasiswa, membuat draf, melengkapi berkas, lalu mengirim pendaftaran.
 */
class PendaftaranTest extends DuskTestCase
{
    use DatabaseTruncation;

    private User $user;

    private Program $program;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create(['nama' => 'Nadia Putri']);
        $profil = Mahasiswa::factory()->for($this->user)->create(['penghasilan_ortu' => 2_000_000]);
        RiwayatPendidikan::factory()->for($profil)->create(['jenjang_id' => $profil->jenjang_id, 'semester' => 5, 'ipk' => 3.62]);

        $this->program = Program::factory()->dibuka()->create([
            'judul' => 'Beasiswa Dusk Berprestasi',
            'jenjang_id' => $profil->jenjang_id,
        ]);
        Persyaratan::factory()->for($this->program)->dokumen('Kartu Tanda Mahasiswa (KTM)')->create();
    }

    public function test_mahasiswa_melihat_program_yang_dibuka_di_katalog(): void
    {
        Program::factory()->create(['judul' => 'Program Masih Draf']);

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->user)
                ->visit('/beasiswa')
                ->assertSee('Beasiswa Dusk Berprestasi')
                ->assertDontSee('Program Masih Draf')
                ->clickLink('Beasiswa Dusk Berprestasi')
                ->assertSee('Persyaratan')
                ->assertSee('Kartu Tanda Mahasiswa (KTM)');
        });
    }

    public function test_pendaftaran_yang_belum_lengkap_tidak_dapat_dikirim(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->user)
                ->visit('/beasiswa/'.$this->program->id)
                ->press('Daftar beasiswa ini')
                ->waitForText('Draf pendaftaran dibuat')
                ->assertSee('Wajib, belum diunggah')
                ->assertSee('Esai motivasi belum ditulis')
                ->assertButtonDisabled('Kirim pendaftaran');
        });

        $this->assertSame(StatusPendaftaran::Draft, Pendaftaran::sole()->status);
    }

    public function test_mahasiswa_dapat_melengkapi_berkas_dan_mengirim_pendaftaran(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->user)
                ->visit('/beasiswa/'.$this->program->id)
                ->press('Daftar beasiswa ini')
                ->waitForText('Draf pendaftaran dibuat')
                ->attach('#unggah-0', $this->fixture('ktm.pdf'))
                ->press('Unggah')
                ->waitForText('Menunggu verifikasi');

            $pendaftaran = Pendaftaran::sole();

            $browser->visit('/mahasiswa/pendaftaran/'.$pendaftaran->id.'/esai')
                ->type('isi', str_repeat('Saya ingin melanjutkan kuliah agar dapat membantu keluarga dan desa saya. ', 4))
                ->press('Simpan draf')
                ->waitForText('Draf esai berhasil disimpan')
                ->visit('/mahasiswa/pendaftaran/'.$pendaftaran->id)
                ->press('Kirim pendaftaran')
                ->acceptDialog()
                ->waitForText('Pendaftaran berhasil dikirim')
                ->assertSee('Dikirim');
        });

        $this->assertSame(StatusPendaftaran::Dikirim, Pendaftaran::sole()->status);
    }

    public function test_esai_kurang_dari_200_karakter_tidak_tersimpan(): void
    {
        $pendaftaran = Pendaftaran::factory()->for($this->user->mahasiswa)->for($this->program)->create();

        $this->browse(function (Browser $browser) use ($pendaftaran) {
            $browser->loginAs($this->user)
                ->visit('/mahasiswa/pendaftaran/'.$pendaftaran->id.'/esai')
                ->type('isi', 'Esai ini terlalu pendek.')
                ->press('Simpan draf')
                ->waitForText('200')
                ->assertDontSee('Draf esai berhasil disimpan');
        });

        $this->assertNull($pendaftaran->fresh()->esai);
    }

    /**
     * Absolute path of a small PDF used for upload steps.
     */
    private function fixture(string $name): string
    {
        $path = storage_path('framework/testing/'.$name);

        if (! is_file($path)) {
            @mkdir(dirname($path), 0755, true);
            file_put_contents($path, "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Kids[]/Count 0>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF\n");
        }

        return $path;
    }
}
