<?php

namespace Tests\Feature\Admin;

use App\Enums\StatusReview;
use App\Models\LaporanStudi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LaporanStudiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_sees_every_report(): void
    {
        $laporan = LaporanStudi::factory()->create(['kendala' => 'Laptop rusak']);

        $this->actingAs($this->admin)
            ->get(route('admin.laporan-studi.index'))
            ->assertOk()
            ->assertSeeText('Laptop rusak')
            ->assertSeeText($laporan->penerima->pendaftaran->mahasiswa->user->nama);
    }

    public function test_admin_can_approve_a_report(): void
    {
        $laporan = LaporanStudi::factory()->create();

        $this->actingAs($this->admin)
            ->patch(route('admin.laporan-studi.review', $laporan), ['status_review' => 'disetujui'])
            ->assertSessionHasNoErrors();

        $this->assertSame(StatusReview::Disetujui, $laporan->refresh()->status_review);
    }

    public function test_asking_for_a_revision_requires_a_note(): void
    {
        $laporan = LaporanStudi::factory()->create();

        $this->actingAs($this->admin)
            ->patch(route('admin.laporan-studi.review', $laporan), ['status_review' => 'revisi'])
            ->assertSessionHasErrors('catatan');

        $this->actingAs($this->admin)
            ->patch(route('admin.laporan-studi.review', $laporan), ['status_review' => 'revisi', 'catatan' => 'KHS buram'])
            ->assertSessionHasNoErrors();

        $laporan->refresh();
        $this->assertSame(StatusReview::Revisi, $laporan->status_review);
        $this->assertSame('KHS buram', $laporan->catatan);
    }

    public function test_admin_can_download_the_proof(): void
    {
        Storage::fake();
        $laporan = LaporanStudi::factory()->create(['bukti_path' => UploadedFile::fake()->create('khs.pdf')->store(LaporanStudi::FOLDER)]);

        $this->actingAs($this->admin)->get(route('laporan-studi.bukti', $laporan))->assertOk()->assertDownload();
    }

    public function test_students_cannot_review(): void
    {
        $laporan = LaporanStudi::factory()->create();

        $this->actingAs($laporan->penerima->pendaftaran->mahasiswa->user)
            ->patch(route('admin.laporan-studi.review', $laporan), ['status_review' => 'disetujui'])
            ->assertForbidden();
    }
}
