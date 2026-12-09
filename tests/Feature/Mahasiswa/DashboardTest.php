<?php

namespace Tests\Feature\Mahasiswa;

use App\Models\LaporanStudi;
use App\Models\Mahasiswa;
use App\Models\Pendaftaran;
use App\Models\Penerima;
use App\Models\Pengumuman;
use App\Models\Program;
use App\Models\RiwayatPendidikan;
use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_without_profile_is_asked_to_complete_it(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('mahasiswa.dashboard'))
            ->assertOk()
            ->assertSeeText('Lengkapi profilmu')
            ->assertSeeText('Isi profil untuk melihat rekomendasi.');
    }

    public function test_dashboard_shows_the_summary_and_next_steps(): void
    {
        $profil = Mahasiswa::factory()
            ->for(Wilayah::factory()->state(['is_3t' => true, 'skor_prioritas' => 100]))
            ->create(['penghasilan_ortu' => 2_000_000, 'jml_tanggungan' => 4, 'punya_kipk' => true]);
        RiwayatPendidikan::factory()->for($profil)->create(['jenjang_id' => $profil->jenjang_id, 'semester' => 3, 'ipk' => 3.5]);

        $cocok = Program::factory()->dibuka()->create(['jenjang_id' => $profil->jenjang_id, 'judul' => 'Beasiswa Cocok', 'deadline' => today()->addDays(5)]);
        $terdaftar = Pendaftaran::factory()->for($profil)->dikirim()->create();
        Pengumuman::factory()->create(['judul' => 'Info umum']);
        Pengumuman::factory()->for($terdaftar->program)->create(['judul' => 'Info khusus pendaftar']);
        Pengumuman::factory()->for(Program::factory())->create(['judul' => 'Info program lain']);

        $this->actingAs($profil->user)
            ->get(route('mahasiswa.dashboard'))
            ->assertOk()
            ->assertSeeText('Kelengkapan profil')
            ->assertSeeText('100,00')
            ->assertSeeText('Beasiswa Cocok')
            ->assertSeeText($terdaftar->program->judul)
            ->assertSeeText($cocok->deadline->translatedFormat('j F Y'))
            ->assertSeeText('Info umum')
            ->assertSeeText('Info khusus pendaftar')
            ->assertDontSeeText('Info program lain');
    }

    public function test_recipients_see_their_study_report_status(): void
    {
        $penerima = Penerima::factory()->create();
        LaporanStudi::factory()->for($penerima)->revisi()->create(['semester' => 2]);

        $this->actingAs($penerima->pendaftaran->mahasiswa->user)
            ->get(route('mahasiswa.dashboard'))
            ->assertOk()
            ->assertSeeText('Laporan terakhir: semester 2')
            ->assertSeeText('Perlu revisi');
    }
}
