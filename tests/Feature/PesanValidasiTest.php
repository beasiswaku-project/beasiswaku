<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * BUG-UAT-02 (BEAS-41): validation messages are in Indonesian and name the rule.
 */
class PesanValidasiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<int, string>  $aturan
     */
    #[DataProvider('daftarAturan')]
    public function test_common_rules_have_an_indonesian_message(mixed $nilai, array $aturan, string $pesan): void
    {
        $this->app->setLocale('id');

        $this->assertSame($pesan, Validator::make(['nilai' => $nilai], ['nilai' => $aturan])->errors()->first('nilai'));
    }

    /**
     * @return array<string, array{mixed, array<int, string>, string}>
     */
    public static function daftarAturan(): array
    {
        return [
            'rentang angka' => [150, ['numeric', 'between:0,100'], 'Nilai harus antara 0 dan 100.'],
            'bukan angka' => ['abc', ['numeric'], 'Nilai harus berupa angka.'],
            'bukan bilangan bulat' => ['1.5', ['integer'], 'Nilai harus berupa bilangan bulat.'],
            'angka terlalu kecil' => [0, ['integer', 'min:1'], 'Nilai minimal 1.'],
            'angka terlalu besar' => [11, ['integer', 'max:10'], 'Nilai maksimal 10.'],
            'bukan tanggal' => ['abc', ['date'], 'Nilai harus berupa tanggal yang valid.'],
            'di luar pilihan' => ['x', ['in:a,b'], 'Nilai yang dipilih tidak valid.'],
        ];
    }

    public function test_gpa_outside_the_range_is_explained(): void
    {
        $user = User::factory()->create();
        $profil = Mahasiswa::factory()->for($user)->create();

        $this->app->setLocale('id');
        $this->actingAs($user)
            ->post(route('mahasiswa.riwayat-pendidikan.store'), ['jenjang_id' => $profil->jenjang_id, 'semester' => 1, 'ipk' => '4,5'])
            ->assertSessionHasErrors(['ipk' => 'IPK harus antara 0 dan 4.']);
    }

    public function test_a_wrong_or_oversized_proof_is_explained(): void
    {
        $user = User::factory()->create();
        Mahasiswa::factory()->for($user)->create();
        $data = ['jenis' => 'akademik', 'nama_kegiatan' => 'Olimpiade', 'tingkat' => 'Nasional'];

        $this->app->setLocale('id');
        $this->actingAs($user)
            ->post(route('mahasiswa.prestasi.store'), [...$data, 'bukti' => UploadedFile::fake()->create('bukti.docx', 10)])
            ->assertSessionHasErrors(['bukti' => 'File bukti harus berformat pdf, jpg, jpeg, png.']);

        $this->actingAs($user)
            ->post(route('mahasiswa.prestasi.store'), [...$data, 'bukti' => UploadedFile::fake()->create('bukti.pdf', 3000, 'application/pdf')])
            ->assertSessionHasErrors(['bukti' => 'Ukuran file bukti maksimal 2048 KB.']);
    }

    public function test_a_file_rejected_by_php_names_the_size_limit(): void
    {
        $this->app->setLocale('id');
        $file = new UploadedFile(__FILE__, 'bukti.pdf', 'application/pdf', UPLOAD_ERR_INI_SIZE);

        $this->assertSame(
            'Bukti gagal diunggah. Pastikan ukuran file maksimal 2 MB.',
            Validator::make(['bukti' => $file], ['bukti' => ['file', 'max:2048']])->errors()->first('bukti'),
        );
    }
}
