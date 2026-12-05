<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VerifikasiDokumenRequest;
use App\Models\Dokumen;
use App\Services\ScoringService;
use Illuminate\Http\RedirectResponse;

class DokumenController extends Controller
{
    /**
     * Mark a document as waiting, valid, or rejected with a note. The
     * verification of an assistance proof changes the economic score, so the
     * program's scores are recalculated.
     */
    public function verifikasi(VerifikasiDokumenRequest $request, Dokumen $dokumen, ScoringService $scoring): RedirectResponse
    {
        $dokumen->status_verifikasi = $request->validated('status_verifikasi');
        $dokumen->catatan_admin = $request->validated('catatan_admin');
        $dokumen->save();

        if (! $dokumen->pendaftaran->isDraft()) {
            $scoring->hitungUlang($dokumen->pendaftaran->program);
        }

        return back()->with('success', "Dokumen \"{$dokumen->jenis_dokumen}\" ditandai {$dokumen->status_verifikasi->label()}.");
    }
}
