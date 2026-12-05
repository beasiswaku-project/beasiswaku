<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    /**
     * Display published announcements meant for everyone; anyone can read them.
     */
    public function __invoke(): View
    {
        return view('pengumuman.index', [
            'pengumuman' => Pengumuman::query()->terbit()->umum()->paginate(10),
        ]);
    }
}
