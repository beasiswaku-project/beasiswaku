<?php

namespace Tests\Feature\Mahasiswa;

use App\Enums\NamaTahap;
use App\Models\Pendaftaran;
use App\Models\Program;
use App\Models\TahapSeleksi;
use App\Models\User;
use App\Services\ScoringService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HasilSeleksiTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_sees_the_score_of_every_component(): void
    {
        $program = Program::factory()->dibuka()->create();
        TahapSeleksi::factory()->for($program)->tahap(NamaTahap::Wawancara)->berjalan()->create();
        $pendaftaran = Pendaftaran::factory()->for($program)->dikirim()->create();
        app(ScoringService::class)->hitungUlang($program);

        $this->actingAs($pendaftaran->mahasiswa->user)
            ->get(route('mahasiswa.pendaftaran.hasil', $pendaftaran))
            ->assertOk()
            ->assertSeeText('Hasil seleksi')
            ->assertSeeText('Wawancara')
            ->assertSeeText('1 dari 1')
            ->assertSeeText('87,50');
    }

    public function test_student_cannot_see_another_students_result(): void
    {
        $pendaftaran = Pendaftaran::factory()->dikirim()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('mahasiswa.pendaftaran.hasil', $pendaftaran))
            ->assertForbidden();
    }

    public function test_a_draft_has_no_result(): void
    {
        $pendaftaran = Pendaftaran::factory()->create();

        $this->actingAs($pendaftaran->mahasiswa->user)
            ->get(route('mahasiswa.pendaftaran.hasil', $pendaftaran))
            ->assertNotFound();
    }
}
