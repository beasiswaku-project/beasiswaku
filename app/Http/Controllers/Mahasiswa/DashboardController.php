<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\KonfigurasiPenilaian;
use App\Models\Pengumuman;
use App\Models\Program;
use App\Services\ScoringService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the student's summary and next steps in one page (KF-32).
     */
    public function __invoke(Request $request, ScoringService $scoring): View
    {
        $profil = $request->user()->mahasiswa?->load([
            'wilayah',
            'riwayatPendidikan',
            'pendaftaran' => fn ($query) => $query->with('program.penyedia')->orderByDesc('id'),
            'penerima' => fn ($query) => $query->with(['pendaftaran.program', 'laporanStudi']),
        ]);

        $rekomendasi = $profil ? Program::rekomendasiUntuk($profil) : collect();
        $konfigurasi = KonfigurasiPenilaian::query()->orderByDesc('versi')->first() ?? new KonfigurasiPenilaian;

        return view('mahasiswa.dashboard', [
            'profil' => $profil,
            'skorEkonomi' => $profil ? $scoring->pratinjauSkorEkonomi($profil, $konfigurasi) : null,
            'rekomendasi' => $rekomendasi->take(3),
            'deadlineTerdekat' => $rekomendasi->pluck('program')->filter(fn (Program $program): bool => $program->deadline !== null)->sortBy('deadline')->take(3)->values(),
            'pengumuman' => Pengumuman::query()->terbit()->untukMahasiswa($profil)->with('program')->limit(3)->get(),
        ]);
    }
}
