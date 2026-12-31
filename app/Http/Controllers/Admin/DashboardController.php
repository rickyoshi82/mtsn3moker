<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\EmployeeProfile;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Dashboard utama Admin.
     */
    public function index(): View
    {
        $stats = [
            'total_siswa' => StudentProfile::where('status', 'aktif')->count() ?: User::where('role', 'siswa')->where('is_active', true)->count(),
            'total_guru' => EmployeeProfile::guru()->active()->count() ?: User::where('role', 'guru')->where('is_active', true)->count(),
            'total_tendik' => EmployeeProfile::tendik()->active()->count() ?: User::where('role', 'tendik')->where('is_active', true)->count(),
            'total_kelas' => Classroom::active()->count(),
            'total_users' => User::where('is_active', true)->count(),
            'tahun_ajaran' => AcademicYear::current()?->nama ?? '-',
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
