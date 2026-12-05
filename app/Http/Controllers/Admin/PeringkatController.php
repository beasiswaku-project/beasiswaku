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
     * score, so the admin can choose recipients in ranking order.
     */
    public function __invoke(Program $program, ScoringService $scoring): View
    {
        $program->load(['penyedia', 'konfigurasi']);

        $pendaftaran = $program->pendaftaran()
            ->terkirim()
            ->with(['mahasiswa.user', 'penilaian', 'penerima'])
            ->orderByRaw('peringkat is null')
            ->orderBy('peringkat')
            ->get();

        return view('admin.program.peringkat', [
            'program' => $program,
            'pendaftaran' => $pendaftaran,
            'skorIpk' => fn (?float $ipk): ?float => $ipk === null ? null : $scoring->skorIpk($ipk),
            'daftarKomponen' => KomponenPenilaian::cases(),
            'jumlahPenerima' => $pendaftaran->filter(fn ($item): bool => $item->penerima !== null)->count(),
        ]);
    }
}
