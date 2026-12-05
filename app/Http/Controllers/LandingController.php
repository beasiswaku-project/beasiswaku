<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Penyedia;
use App\Models\Program;
use Illuminate\View\View;

class LandingController extends Controller
{
    /**
     * Display the public landing page with a preview of open scholarships.
     */
    public function __invoke(): View
    {
        return view('landing', [
            'statistik' => [
                'program' => Program::query()->terbuka()->count(),
                'kuota' => (int) Program::query()->terbuka()->sum('kuota'),
                'penyedia' => Penyedia::query()->count(),
            ],
            'daftarKategori' => Kategori::query()->orderBy('nama_kategori')->pluck('nama_kategori'),
            'programUnggulan' => Program::query()
                ->terbuka()
                ->with(['penyedia', 'kategori', 'jenjang'])
                ->orderByRaw('deadline is null')
                ->orderBy('deadline')
                ->limit(3)
                ->get(),
        ]);
    }
}
