<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Dashboard Siswa.
     */
    public function index(): View
    {
        /** @var User $user */
        $user = auth()->user();
        $student = $user->studentProfile;
        $enrollment = $student?->currentEnrollment()->with(['classroom.waliKelas', 'academicYear'])->first();

        return view('siswa.dashboard', compact('student', 'enrollment'));
    }
}
