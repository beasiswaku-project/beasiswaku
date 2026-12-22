<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\JadwalWawancara;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalWawancaraController extends Controller
{
    /**
     * Display only the student's own interview appointments.
     */
    public function __invoke(Request $request): View
    {
        $jadwal = JadwalWawancara::query()
            ->whereRelation('pendaftaran', 'mahasiswa_id', $request->user()->mahasiswa?->id)
            ->with('pendaftaran.program.penyedia')
            ->orderByDesc('tanggal')
            ->get();

        return view('mahasiswa.jadwal-wawancara.index', ['jadwal' => $jadwal]);
    }
}
