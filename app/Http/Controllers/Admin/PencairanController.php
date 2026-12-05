<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPencairan;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PencairanRequest;
use App\Models\Pencairan;
use App\Models\Penerima;
use Illuminate\Http\RedirectResponse;

/**
 * Disbursements are listed on the recipient detail page. They only record
 * that funds were sent; no real payment is processed.
 */
class PencairanController extends Controller
{
    /**
     * Record a disbursement for an active recipient.
     */
    public function store(PencairanRequest $request, Penerima $penerima): RedirectResponse
    {
        if (! $penerima->isAktif()) {
            return to_route('admin.penerima.show', $penerima)
                ->with('error', 'Pencairan hanya dapat dicatat untuk penerima berstatus Aktif.');
        }

        $pencairan = new Pencairan($request->safe()->only(['periode', 'jumlah']));
        $this->isiStatus($pencairan, $request);
        $penerima->pencairan()->save($pencairan);

        return to_route('admin.penerima.show', $penerima)
            ->with('success', "Pencairan periode {$pencairan->periode} berhasil dicatat.");
    }

    /**
     * Update a disbursement, for example once the funds are disbursed.
     */
    public function update(PencairanRequest $request, Pencairan $pencairan): RedirectResponse
    {
        $pencairan->fill($request->safe()->only(['periode', 'jumlah']));
        $this->isiStatus($pencairan, $request);
        $pencairan->save();

        return to_route('admin.penerima.show', $pencairan->penerima_id)
            ->with('success', "Pencairan periode {$pencairan->periode} berhasil diperbarui.");
    }

    /**
     * Delete a wrongly entered disbursement.
     */
    public function destroy(Pencairan $pencairan): RedirectResponse
    {
        $pencairan->delete();

        return to_route('admin.penerima.show', $pencairan->penerima_id)
            ->with('success', "Pencairan periode {$pencairan->periode} berhasil dihapus.");
    }

    /**
     * The disbursement date only applies once the funds are disbursed.
     */
    private function isiStatus(Pencairan $pencairan, PencairanRequest $request): void
    {
        $pencairan->status = $request->enum('status', StatusPencairan::class);
        $pencairan->tgl_cair = $pencairan->status === StatusPencairan::Dicairkan ? $request->validated('tgl_cair') : null;
    }
}
