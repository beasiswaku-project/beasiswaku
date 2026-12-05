<?php

namespace Tests\Feature\Admin;

use App\Models\KonfigurasiPenilaian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KonfigurasiPenilaianTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    /**
     * @param  array<string, mixed>  $ubah
     * @return array<string, mixed>
     */
    private function data(array $ubah = []): array
    {
        return array_replace_recursive([
            'bobot' => ['ekonomi' => 40, 'ipk' => 20, 'prestasi' => 15, 'esai' => 10, 'wawancara' => 15],
            'bobot_ekonomi' => ['penghasilan' => 50, 'bantuan' => 25, 'wilayah' => 25],
            'batas_penghasilan' => [500_000, 1_000_000, 1_500_000, 2_000_000, 3_000_000],
            'desil_dtsen_maksimum' => 4,
            'kurang_mampu_per_kapita' => 1_000_000,
        ], $ubah);
    }

    public function test_admin_sees_the_version_history(): void
    {
        KonfigurasiPenilaian::factory()->create(['versi' => 7]);

        $this->actingAs($this->admin)
            ->get(route('admin.konfigurasi-penilaian.index'))
            ->assertOk()
            ->assertSeeText('Riwayat versi')
            ->assertSeeText('Skor ekonomi 40%');
    }

    public function test_admin_can_create_a_new_version(): void
    {
        KonfigurasiPenilaian::factory()->create(['versi' => 1]);

        $this->actingAs($this->admin)
            ->post(route('admin.konfigurasi-penilaian.store'), $this->data([
                'bobot' => ['ekonomi' => 50, 'ipk' => 10],
                'kurang_mampu_per_kapita' => 1_100_000,
            ]))
            ->assertRedirect(route('admin.konfigurasi-penilaian.index'))
            ->assertSessionHas('success');

        $versi = KonfigurasiPenilaian::query()->where('versi', 2)->sole();
        $this->assertSame(0.5, $versi->bobotNilaiAkhir()['ekonomi']);
        $this->assertSame(0.1, $versi->bobotNilaiAkhir()['ipk']);
        $this->assertSame(1_100_000, $versi->ambangKurangMampu());
        $this->assertSame(['maksimum' => 500_000, 'skor' => 100], $versi->batasPenghasilan()[0]);
        $this->assertSame($this->admin->id, $versi->dibuat_oleh);
        $this->assertDatabaseHas('log_aktivitas', ['aksi' => 'konfigurasi_penilaian.tambah', 'entitas_id' => $versi->id]);
    }

    public function test_weights_must_add_up_to_one_hundred_percent(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.konfigurasi-penilaian.store'), $this->data(['bobot' => ['ekonomi' => 45]]))
            ->assertSessionHasErrors('bobot');

        $this->actingAs($this->admin)
            ->post(route('admin.konfigurasi-penilaian.store'), $this->data(['bobot_ekonomi' => ['wilayah' => 10]]))
            ->assertSessionHasErrors('bobot_ekonomi');

        $this->assertDatabaseCount('konfigurasi_penilaian', 0);
    }

    public function test_income_brackets_must_increase(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.konfigurasi-penilaian.store'), $this->data(['batas_penghasilan' => [1_000_000, 500_000]]))
            ->assertSessionHasErrors('batas_penghasilan');
    }

    public function test_students_cannot_create_versions(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.konfigurasi-penilaian.store'), $this->data())
            ->assertForbidden();
    }
}
