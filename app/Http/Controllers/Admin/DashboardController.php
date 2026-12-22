<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the operational summary of the selection process (KF-33).
     */
    public function __invoke(DashboardService $dashboard): View
    {
        return view('admin.dashboard', $dashboard->ringkasanAdmin());
    }
}
