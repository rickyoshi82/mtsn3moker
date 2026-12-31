<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Dashboard Guru.
     */
    public function index(): View
    {
        /** @var User $user */
        $user = auth()->user();
        $profile = $user->employeeProfile;
        $kelasWali = $profile?->classroomsAsWali()->withCount('students')->get() ?? collect();

        return view('guru.dashboard', compact('profile', 'kelasWali'));
    }
}
