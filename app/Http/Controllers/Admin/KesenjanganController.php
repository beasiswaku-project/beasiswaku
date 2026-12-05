<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KesenjanganController extends Controller
{
    /**
     * Display the gap indicators (KF-34) filtered by program and year of selection.
     */
    public function __invoke(Request $request, DashboardService $dashboard): View
    {
        $programId = $request->integer('program') ?: null;
        $tahun = $request->integer('periode') ?: null;

        return view('admin.dashboard.kesenjangan', [
            ...$dashboard->kesenjangan($programId, $tahun),
            'programId' => $programId,
            'tahun' => $tahun,
            'daftarProgram' => Program::query()->orderBy('judul')->get(['id', 'judul']),
            'daftarTahun' => $dashboard->daftarTahun(),
        ]);
    }
}
