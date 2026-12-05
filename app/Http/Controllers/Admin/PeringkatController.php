<?php

namespace App\Http\Controllers\Admin;

use App\Enums\KomponenPenilaian;
use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Services\ScoringService;
use Illuminate\View\View;

class PeringkatController extends Controller
{
    /**
     * Display the program's applicants ordered by rank, with every component
     * score, so the admin can decide who becomes a recipient.
     */
    public function __invoke(Program $program, ScoringService $scoring): View
    {
        $program->load(['penyedia', 'konfigurasi']);

        $pendaftaran = $program->pendaftaran()
            ->terkirim()
            ->with(['mahasiswa.user', 'penilaian'])
            ->orderByRaw('peringkat is null')
            ->orderBy('peringkat')
            ->get();

        return view('admin.program.peringkat', [
            'program' => $program,
            'pendaftaran' => $pendaftaran,
            'skorIpk' => fn (?float $ipk): ?float => $ipk === null ? null : $scoring->skorIpk($ipk),
            'daftarKomponen' => KomponenPenilaian::cases(),
        ]);
    }
}
