<?php

namespace App\Http\Controllers;

use App\Models\Testimoni;
use Illuminate\View\View;

class TestimoniController extends Controller
{
    /**
     * Display approved testimonials; anyone can read them.
     */
    public function __invoke(): View
    {
        return view('testimoni.index', [
            'testimoni' => Testimoni::query()
                ->disetujui()
                ->with(['penerima.pendaftaran.mahasiswa.user', 'penerima.pendaftaran.program'])
                ->latest('id')
                ->paginate(12),
        ]);
    }
}
