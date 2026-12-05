<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Services\ScoringService;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class HasilSeleksiController extends Controller
{
    /**
     * Display the student's selection status, the running stage, and the
     * score of every component (KF-22), so the result can be traced.
     */
    public function __invoke(Pendaftaran $pendaftaran, ScoringService $scoring): View
    {
        Gate::authorize('view', $pendaftaran);

        abort_if($pendaftaran->isDraft(), 404);

        $pendaftaran->load(['program.penyedia', 'program.konfigurasi', 'program.tahapSeleksi', 'penilaian']);

        return view('mahasiswa.pendaftaran.hasil', [
            'pendaftaran' => $pendaftaran,
            'rincian' => $scoring->rincian($pendaftaran, $pendaftaran->program->konfigurasi),
            'tahapBerjalan' => $pendaftaran->program->tahapSeleksi->first(fn ($tahap): bool => $tahap->isBerjalan()),
            'jumlahPeserta' => $pendaftaran->program->pendaftaran()->whereNotNull('peringkat')->count(),
        ]);
    }
}
