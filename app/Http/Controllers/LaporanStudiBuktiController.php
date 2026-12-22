<?php

namespace App\Http\Controllers;

use App\Models\LaporanStudi;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanStudiBuktiController extends Controller
{
    /**
     * Stream a progress report's proof file to its owner or an admin.
     */
    public function __invoke(LaporanStudi $laporanStudi): StreamedResponse
    {
        Gate::authorize('view', $laporanStudi);

        abort_unless($laporanStudi->bukti_path && Storage::exists($laporanStudi->bukti_path), 404);

        $ekstensi = pathinfo($laporanStudi->bukti_path, PATHINFO_EXTENSION);

        return Storage::download($laporanStudi->bukti_path, "laporan-studi-semester-{$laporanStudi->semester}-{$laporanStudi->id}.{$ekstensi}");
    }
}
