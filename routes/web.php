<?php

use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\ClassroomController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\LandingPageController as AdminLandingPageController;
use App\Http\Controllers\Admin\PpdbCommitteeController;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\SemesterController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\CalonSiswa\DaftarUlangController as CalonSiswaDaftarUlangController;
use App\Http\Controllers\CalonSiswa\DashboardController as CalonSiswaDashboardController;
use App\Http\Controllers\CalonSiswa\ExamController as CalonSiswaExamController;
use App\Http\Controllers\CalonSiswa\RegistrationController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\KepalaMadrasah\DashboardController as KepalaMadrasahDashboardController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\Ppdb\Management\AssignmentController as PpdbAssignmentController;
use App\Http\Controllers\Ppdb\Management\ExamController as PpdbExamController;
use App\Http\Controllers\Ppdb\Management\GraduationVerificationController as PpdbGraduationVerificationController;
use App\Http\Controllers\Ppdb\Management\QuestionController as PpdbQuestionController;
use App\Http\Controllers\Ppdb\Management\RegistrationController as PpdbManagementRegistrationController;
use App\Http\Controllers\Ppdb\Management\ResultController as PpdbResultController;
use App\Http\Controllers\Ppdb\RegistrationController as PpdbRegistrationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Tendik\DashboardController as TendikDashboardController;
use App\Models\User;
use App\Services\SessionTokenService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

/**
 * Semua route web didaftarkan dengan prefiks token sesi opsional
 * ("/{uuid}/..."). Dengan begitu beberapa sesi login dapat hidup berdampingan
 * di browser yang sama karena setiap token memakai cookie sesi yang berbeda.
 */
$registerWebRoutes = function (): void {
    Route::get('/', [LandingPageController::class, 'index'])->name('home');

    Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
    Route::get('/berita/{berita}', [BeritaController::class, 'show'])->name('berita.show');

    /*
    |--------------------------------------------------------------------------
    | Sesi Login Baru
    |--------------------------------------------------------------------------
    | Membuat token UUID baru lalu membuka halaman login pada sesi terpisah.
    */
    Route::get('/sesi-baru', function (SessionTokenService $sessionTokens): RedirectResponse {
        abort_unless($sessionTokens->isEnabled(), 404);

        return new RedirectResponse($sessionTokens->url($sessionTokens->generate(), 'login'));
    })->name('session.new');

    /*
    |--------------------------------------------------------------------------
    | PPDB — Pendaftaran Publik
    |--------------------------------------------------------------------------
    */
    Route::get('/ppdb', [PpdbRegistrationController::class, 'landing'])->name('ppdb.landing');
    Route::get('/ppdb/live-score', [PpdbRegistrationController::class, 'liveScores'])->name('ppdb.live-score');

    Route::middleware('guest')->group(function () {
        Route::get('/ppdb/daftar', [PpdbRegistrationController::class, 'create'])->name('ppdb.register');
        Route::post('/ppdb/daftar', [PpdbRegistrationController::class, 'store'])->name('ppdb.register.store');
    });

    /*
    |--------------------------------------------------------------------------
    | Authenticated Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['auth'])->group(function () {
        // Dashboard Redirector (routes dynamically to role dashboard)
        Route::get('/dashboard', function () {
            /** @var User $user */
            $user = auth()->user();

            return redirect()->route($user->dashboardRoute());
        })->name('dashboard');

        // Profile
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        // ── Admin (khusus role admin) ──────────────────────────────────────
        Route::middleware('role:admin')
            ->prefix('admin')
            ->name('admin.')
            ->group(function () {
                Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

                // Manajemen hak akses fitur per role (RBAC)
                Route::get('role-permissions', [RolePermissionController::class, 'index'])->name('role-permissions.index');
                Route::put('role-permissions/{role}', [RolePermissionController::class, 'update'])->name('role-permissions.update');
            });

        // ── Fitur administrasi (berbasis permission/RBAC) ──────────────────
        Route::prefix('admin')
            ->name('admin.')
            ->group(function () {
                Route::middleware('permission:users.manage')->group(function () {
                    // Manajemen seluruh akun pengguna sistem
                    Route::get('users/datatable', [UserController::class, 'datatable'])->name('users.datatable');
                    Route::resource('users', UserController::class)->except(['show']);
                });

                Route::middleware('permission:ppdb.committees.manage')->group(function () {
                    // Penunjukan guru sebagai panitia PPDB
                    Route::resource('ppdb-committees', PpdbCommitteeController::class)
                        ->only(['index', 'store', 'destroy'])
                        ->parameters(['ppdb-committees' => 'ppdbCommittee']);
                });

                Route::middleware('permission:students.manage')->group(function () {
                    // Fase 2 — Administrasi data master
                    Route::resource('students', StudentController::class)->except(['show']);
                });

                Route::middleware('permission:employees.manage')->group(function () {
                    Route::get('employees/archived', [EmployeeController::class, 'archived'])->name('employees.archived');
                    Route::post('employees/{id}/restore', [EmployeeController::class, 'restore'])->name('employees.restore');
                    Route::resource('employees', EmployeeController::class)->except(['show']);
                });

                Route::middleware('permission:classrooms.manage')->group(function () {
                    Route::resource('classrooms', ClassroomController::class)->except(['show']);
                });

                Route::middleware('permission:enrollments.manage')->group(function () {
                    Route::resource('enrollments', EnrollmentController::class)->only(['index', 'create', 'store', 'destroy']);
                });

                Route::middleware('permission:academic.manage')->group(function () {
                    Route::resource('academic-years', AcademicYearController::class)
                        ->except(['show'])
                        ->parameters(['academic-years' => 'academicYear']);
                    Route::post('academic-years/{academicYear}/activate', [AcademicYearController::class, 'activate'])
                        ->name('academic-years.activate');

                    Route::post('academic-years/{academicYear}/semesters', [SemesterController::class, 'store'])
                        ->name('semesters.store');
                    Route::patch('semesters/{semester}', [SemesterController::class, 'update'])
                        ->name('semesters.update');
                    Route::delete('semesters/{semester}', [SemesterController::class, 'destroy'])
                        ->name('semesters.destroy');
                    Route::post('semesters/{semester}/activate', [SemesterController::class, 'activate'])
                        ->name('semesters.activate');
                });

                Route::middleware('permission:landing.manage')->group(function () {
                    // Konten halaman beranda publik
                    Route::get('landing-page', [AdminLandingPageController::class, 'edit'])->name('landing-page.edit');
                    Route::put('landing-page', [AdminLandingPageController::class, 'update'])->name('landing-page.update');

                    Route::resource('berita', AdminBeritaController::class)
                        ->except(['show'])
                        ->parameters(['berita' => 'berita']);
                });
            });

        // ── PPDB (Admin & Guru Panitia) ────────────────────────────────────
        Route::middleware(['permission:ppdb.manage', 'ppdb.panitia'])
            ->prefix('ppdb-panitia')
            ->name('ppdb.manage.')
            ->group(function () {
                Route::get('pendaftar', [PpdbManagementRegistrationController::class, 'index'])->name('registrations.index');
                Route::get('pendaftar/{registration}', [PpdbManagementRegistrationController::class, 'show'])->name('registrations.show');
                Route::post('pendaftar/{registration}/verify', [PpdbManagementRegistrationController::class, 'verify'])->name('registrations.verify');
                Route::post('pendaftar/{registration}/reject', [PpdbManagementRegistrationController::class, 'reject'])->name('registrations.reject');

                Route::resource('exams', PpdbExamController::class)
                    ->except(['show'])
                    ->parameters(['exams' => 'exam']);
                Route::post('exams/{exam}/publish', [PpdbExamController::class, 'publish'])->name('exams.publish');
                Route::post('exams/{exam}/close', [PpdbExamController::class, 'close'])->name('exams.close');

                Route::post('exams/{exam}/questions', [PpdbQuestionController::class, 'store'])->name('questions.store');
                Route::patch('questions/{question}', [PpdbQuestionController::class, 'update'])->name('questions.update');
                Route::delete('questions/{question}', [PpdbQuestionController::class, 'destroy'])->name('questions.destroy');

                Route::get('jadwal', [PpdbAssignmentController::class, 'index'])->name('assignments.index');
                Route::post('jadwal', [PpdbAssignmentController::class, 'store'])->name('assignments.store');
                Route::delete('jadwal/{assignment}', [PpdbAssignmentController::class, 'destroy'])->name('assignments.destroy');

                Route::get('hasil', [PpdbResultController::class, 'index'])->name('results.index');
                Route::get('hasil/datatable', [PpdbResultController::class, 'datatable'])->name('results.datatable');
                Route::patch('hasil/kuota', [PpdbResultController::class, 'simpanKuota'])->name('results.kuota');
                Route::patch('hasil/pengumuman', [PpdbResultController::class, 'simpanPengumuman'])->name('results.pengumuman');
                Route::post('hasil/kelulusan', [PpdbResultController::class, 'tetapkanKelulusan'])->name('results.kelulusan');
                Route::get('hasil/siswa/{registration}', [PpdbResultController::class, 'student'])->name('results.student');
                Route::get('hasil/{assignment}', [PpdbResultController::class, 'show'])->name('results.show');

                Route::get('verifikasi-kelulusan', [PpdbGraduationVerificationController::class, 'index'])->name('graduation-verifications.index');
                Route::get('verifikasi-kelulusan/{registration}', [PpdbGraduationVerificationController::class, 'show'])->name('graduation-verifications.show');
                Route::get('verifikasi-kelulusan/{registration}/cetak', [PpdbGraduationVerificationController::class, 'cetak'])->name('graduation-verifications.cetak');
                Route::post('verifikasi-kelulusan/{registration}/verify', [PpdbGraduationVerificationController::class, 'verify'])->name('graduation-verifications.verify');
                Route::post('verifikasi-kelulusan/{registration}/reject', [PpdbGraduationVerificationController::class, 'reject'])->name('graduation-verifications.reject');
                Route::post('verifikasi-kelulusan/{registration}/reset', [PpdbGraduationVerificationController::class, 'resetVerification'])->name('graduation-verifications.reset');

                Route::post('reset', [PpdbManagementRegistrationController::class, 'resetPpdb'])->name('reset');
            });

        // ── Kepala Madrasah ────────────────────────────────────────────────
        Route::middleware('role:kepala_madrasah,admin')
            ->prefix('kepala-madrasah')
            ->name('kepala-madrasah.')
            ->group(function () {
                Route::get('/dashboard', [KepalaMadrasahDashboardController::class, 'index'])->name('dashboard');
            });

        // ── Guru ───────────────────────────────────────────────────────────
        Route::middleware('role:guru,admin')
            ->prefix('guru')
            ->name('guru.')
            ->group(function () {
                Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');
            });

        // ── Tendik ─────────────────────────────────────────────────────────
        Route::middleware('role:tendik,admin')
            ->prefix('tendik')
            ->name('tendik.')
            ->group(function () {
                Route::get('/dashboard', [TendikDashboardController::class, 'index'])->name('dashboard');
            });

        // ── Siswa ──────────────────────────────────────────────────────────
        Route::middleware('role:siswa')
            ->prefix('siswa')
            ->name('siswa.')
            ->group(function () {
                Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');
            });

        // ── Calon Siswa (PPDB) ─────────────────────────────────────────────
        Route::middleware('role:calon_siswa')
            ->prefix('calon-siswa')
            ->name('calon-siswa.')
            ->group(function () {
                Route::get('/dashboard', [CalonSiswaDashboardController::class, 'index'])->name('dashboard');

                Route::middleware('permission:calon-siswa.registration')->group(function () {
                    Route::get('pendaftaran/edit', [RegistrationController::class, 'edit'])->name('registration.edit');
                    Route::put('pendaftaran', [RegistrationController::class, 'update'])->name('registration.update');
                });

                Route::middleware('permission:calon-siswa.exams')->group(function () {
                    Route::get('tes', [CalonSiswaExamController::class, 'index'])->name('exams.index');
                    Route::get('tes/{assignment}', [CalonSiswaExamController::class, 'show'])->name('exams.show');
                    Route::post('tes/{assignment}/mulai', [CalonSiswaExamController::class, 'start'])->name('exams.start');
                    Route::get('tes/{assignment}/kerjakan', [CalonSiswaExamController::class, 'work'])->name('exams.work');
                    Route::post('tes/{assignment}/jawaban', [CalonSiswaExamController::class, 'saveAnswer'])->name('exams.answers.save');
                    Route::post('tes/{assignment}/kumpulkan', [CalonSiswaExamController::class, 'submit'])->name('exams.submit');
                    Route::get('tes/{assignment}/hasil', [CalonSiswaExamController::class, 'result'])->name('exams.result');
                });

                Route::middleware('permission:calon-siswa.daftar-ulang')->group(function () {
                    Route::get('daftar-ulang', [CalonSiswaDaftarUlangController::class, 'create'])->name('daftar-ulang.create');
                    Route::post('daftar-ulang', [CalonSiswaDaftarUlangController::class, 'store'])->name('daftar-ulang.store');
                });
            });
    });

    require __DIR__.'/auth.php';
};

// Route biasa didaftarkan lebih dulu agar menjadi acuan generator URL. Token
// kemudian disisipkan oleh SessionTokenUrlGenerator saat request berjalan di
// sesi bertoken, sehingga URL hasil route() tetap mengarah ke route bertoken.
$registerWebRoutes();

Route::prefix('{sessionToken}')
    ->name('token.')
    ->where(['sessionToken' => SessionTokenService::UUID_PATTERN])
    ->group($registerWebRoutes);
