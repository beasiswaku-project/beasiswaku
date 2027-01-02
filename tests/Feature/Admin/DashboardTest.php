<?php

namespace Tests\Feature\Admin;

use App\Enums\StatusPendaftaran;
use App\Models\Dokumen;
use App\Models\Pendaftaran;
use App\Models\Penerima;
use App\Models\Program;
use App\Models\User;
use App\Models\Wilayah;
use App\Services\DashboardService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    /**
     * A submitted registration whose snapshot points at the given region.
     *
     * @param  array<string, mixed>  $snapshot
     */
    private function pendaftaran(Program $program, Wilayah $wilayah, array $snapshot = []): Pendaftaran
    {
        return Pendaftaran::factory()->for($program)->dikirim()->create([
            'snapshot_ekonomi' => [
                'penghasilan_ortu' => 8_000_000,
                'jml_tanggungan' => 4,
                'wilayah_id' => $wilayah->id,
                'is_3t' => $wilayah->is_3t,
                ...$snapshot,
            ],
        ]);
    }

    public function test_admin_dashboard_shows_the_operational_summary(): void
    {
        $program = Program::factory()->dibuka()->create(['judul' => 'Beasiswa Terdekat']);
        $pendaftaran = Pendaftaran::factory()->for($program)->dikirim()->count(3)->create();
        Penerima::factory()->for($pendaftaran[0])->create();
        Dokumen::factory()->for($pendaftaran[1])->create();
        Pendaftaran::factory()->for($program)->create();

        $ringkasan = app(DashboardService::class)->ringkasanAdmin();

        $this->assertSame(1, $ringkasan['beasiswaAktif']);
        $this->assertSame(3, $ringkasan['totalPendaftar']);
        $this->assertSame(33.3, $ringkasan['rasioDiterima']);
        $this->assertSame(1, $ringkasan['dokumenMenunggu']);
        $this->assertSame(3, $ringkasan['perStatus'][StatusPendaftaran::Dikirim->label()]);

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Beasiswa aktif')
            ->assertSeeText('33,3%')
            ->assertSeeText('Beasiswa Terdekat');
    }

    public function test_gap_dashboard_computes_the_indicators(): void
    {
        $program = Program::factory()->create();
        $papua = Wilayah::factory()->create(['provinsi' => 'Papua', 'is_3t' => true]);
        $jawa = Wilayah::factory()->create(['provinsi' => 'Jawa Barat', 'is_3t' => false]);

        // Low income through per-capita income (Rp900.000 ≤ Rp1.000.000).
        Penerima::factory()->for($this->pendaftaran($program, $papua, ['penghasilan_ortu' => 3_600_000]))->create();
        // Low income through a valid KIP-K proof.
        $kipk = $this->pendaftaran($program, $jawa, ['punya_kipk' => true]);
        Dokumen::factory()->for($kipk)->valid()->create(['jenis_dokumen' => Dokumen::BUKTI_KIPK]);
        Penerima::factory()->for($kipk)->create();
        // Not low income, and revoked recipients are left out.
        Penerima::factory()->for($this->pendaftaran($program, $jawa))->create();
        Penerima::factory()->for($this->pendaftaran($program, $papua, ['penghasilan_ortu' => 1_000_000]))->dicabut()->create();

        $hasil = app(DashboardService::class)->kesenjangan($program->id, (int) today()->format('Y'));

        $this->assertSame(3, $hasil['populasi']);
        $this->assertSame(66.7, $hasil['persenKurangMampu']);
        $this->assertSame(33.3, $hasil['persen3t']);
        $this->assertSame(['provinsi' => 'Jawa Barat', 'jumlah' => 2, 'persen' => 66.7], $hasil['sebaranProvinsi'][0]);

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard.kesenjangan', ['program' => $program->id]))
            ->assertOk()
            ->assertSeeText('66,7%')
            ->assertSeeText('Papua');
    }

    public function test_gap_dashboard_compares_valid_applicants_with_recipients(): void
    {
        $program = Program::factory()->create();
        $papua = Wilayah::factory()->create(['provinsi' => 'Papua', 'is_3t' => true]);
        $jawa = Wilayah::factory()->create(['provinsi' => 'Jawa Barat', 'is_3t' => false]);

        Penerima::factory()->for($this->pendaftaran($program, $papua))->create();
        $this->pendaftaran($program, $jawa);

        $pembanding = app(DashboardService::class)->kesenjangan($program->id, null)['pembanding'];

        $this->assertSame(['jumlah' => 2, 'persenKurangMampu' => 0.0, 'persen3t' => 50.0], $pembanding['pendaftar']);
        $this->assertSame(['jumlah' => 1, 'persenKurangMampu' => 0.0, 'persen3t' => 100.0], $pembanding['penerima']);
    }

    public function test_gap_dashboard_says_when_no_data_is_available(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.dashboard.kesenjangan'))
            ->assertOk()
            ->assertSeeText('Data belum tersedia');
    }

    public function test_students_cannot_open_the_gap_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard.kesenjangan'))
            ->assertForbidden();
    }

    public function test_students_cannot_open_the_admin_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }
}
