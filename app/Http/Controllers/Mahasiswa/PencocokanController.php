<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PencocokanController extends Controller
{
    /**
     * Recommend open programs that match the student's current profile; see
     * Program::rekomendasiUntuk() for the matching and ordering rules.
     */
    public function __invoke(Request $request): View
    {
        $profil = $request->user()->mahasiswa?->load(['wilayah', 'riwayatPendidikan']);

        return view('mahasiswa.beasiswa.pencocokan', [
            'profil' => $profil,
            'rekomendasi' => $profil ? Program::rekomendasiUntuk($profil) : collect(),
        ]);
    }
}
