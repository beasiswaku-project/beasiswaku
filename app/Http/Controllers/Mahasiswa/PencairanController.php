<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Pencairan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PencairanController extends Controller
{
    /**
     * Display the disbursement history of the student's own scholarships.
     */
    public function __invoke(Request $request): View
    {
        $pencairan = Pencairan::query()
            ->whereRelation('penerima.pendaftaran', 'mahasiswa_id', $request->user()->mahasiswa?->id)
            ->with('penerima.pendaftaran.program')
            ->orderByDesc('id')
            ->get();

        return view('mahasiswa.pencairan.index', ['pencairan' => $pencairan]);
    }
}
