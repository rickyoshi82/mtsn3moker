<?php

namespace App\Http\Controllers\Tendik;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Dashboard Tendik.
     */
    public function index(): View
    {
        return view('tendik.dashboard');
    }
}
