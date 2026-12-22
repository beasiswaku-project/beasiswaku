<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The read-only audit trail of admin actions (KF-35), filterable by actor,
 * action, and date. There is no way to change or delete an entry.
 */
class LogAktivitasController extends Controller
{
    /**
     * Display the activity log, newest first.
     */
    public function __invoke(Request $request): View
    {
        $filter = $request->only(['pelaku', 'aksi', 'dari', 'sampai']);

        $log = LogAktivitas::query()
            ->with('pelaku')
            ->filter($filter)
            ->latest('created_at')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.log-aktivitas.index', [
            'log' => $log,
            'filter' => $filter,
            'daftarPelaku' => User::query()->where('role', UserRole::Admin)->orderBy('nama')->get(['id', 'nama']),
            'daftarAksi' => LogAktivitas::AKSI,
        ]);
    }
}
