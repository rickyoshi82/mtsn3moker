<?php

use App\Models\AcademicYear;
use App\Models\ClassEnrollment;
use App\Models\Classroom;
use App\Models\EmployeeProfile;
use App\Models\Semester;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('admin dapat membuka seluruh halaman administrasi data master', function () {
    $admin = User::factory()->admin()->create();

    $routes = [
        'admin.students.index',
        'admin.students.create',
        'admin.employees.index',
        'admin.employees.create',
        'admin.academic-years.index',
        'admin.academic-years.create',
        'admin.classrooms.index',
        'admin.classrooms.create',
        'admin.enrollments.index',
        'admin.enrollments.create',
    ];

    foreach ($routes as $route) {
        $this->actingAs($admin)->get(route($route))->assertOk();
    }
});

test('non-admin tidak dapat mengakses halaman administrasi data master', function (string $route) {
    $siswa = User::factory()->siswa()->create();

    $this->actingAs($siswa)->get(route($route))->assertForbidden();
})->with([
    'data siswa' => ['admin.students.index'],
    'tambah siswa' => ['admin.students.create'],
    'data pegawai' => ['admin.employees.index'],
    'tambah pegawai' => ['admin.employees.create'],
    'tahun ajaran' => ['admin.academic-years.index'],
    'tambah tahun ajaran' => ['admin.academic-years.create'],
    'data kelas' => ['admin.classrooms.index'],
    'tambah kelas' => ['admin.classrooms.create'],
    'penempatan siswa' => ['admin.enrollments.index'],
    'tempatkan siswa' => ['admin.enrollments.create'],
]);

test('admin dapat menambah siswa beserta akun login-nya', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->post(route('admin.students.store'), [
        'nis' => '240100',
        'nisn' => '0012345678',
        'nik' => '3516010101010001',
        'nama_lengkap' => 'Siti Aminah',
        'jenis_kelamin' => 'P',
        'tempat_lahir' => 'Mojokerto',
        'tanggal_lahir' => '2012-01-01',
        'agama' => 'Islam',
        'alamat' => 'Jl. Pendidikan No. 1',
        'no_hp' => '081234567890',
        'nama_ayah' => 'Ahmad',
        'nama_ibu' => 'Khadijah',
        'status' => 'aktif',
        'tanggal_masuk' => '2026-07-15',
        'email' => 'siti.aminah@example.test',
    ]);

    $response->assertRedirect(route('admin.students.index'));
    $response->assertSessionHas('success');

    $student = StudentProfile::where('nis', '240100')->firstOrFail();
    $user = $student->user;

    expect($student->nama_lengkap)->toBe('Siti Aminah');
    expect($user)->not->toBeNull();
    expect($user->role)->toBe('siswa');
    expect($user->is_active)->toBeTrue();
    expect($user->name)->toBe('Siti Aminah');
    expect(Hash::check('password', $user->password))->toBeTrue();
});

test('admin dapat memperbarui siswa dan menonaktifkan akunnya', function () {
    $admin = User::factory()->admin()->create();
    $student = StudentProfile::factory()->create();

    $response = $this->actingAs($admin)->patch(route('admin.students.update', $student), [
        'nis' => $student->nis,
        'nama_lengkap' => 'Nama Siswa Baru',
        'jenis_kelamin' => $student->jenis_kelamin,
        'agama' => $student->agama,
        'status' => 'nonaktif',
        'email' => $student->user->email,
    ]);

    $response->assertRedirect(route('admin.students.index'));

    $student->refresh();

    expect($student->nama_lengkap)->toBe('Nama Siswa Baru');
    expect($student->status)->toBe('nonaktif');
    expect($student->user->fresh()->is_active)->toBeFalse();
});

test('admin dapat mengarsipkan siswa tanpa menghapus akun secara permanen', function () {
    $admin = User::factory()->admin()->create();
    $student = StudentProfile::factory()->create();
    $userId = $student->user_id;

    $response = $this->actingAs($admin)->delete(route('admin.students.destroy', $student));

    $response->assertRedirect(route('admin.students.index'));

    expect(StudentProfile::find($student->id))->toBeNull();
    expect(StudentProfile::withTrashed()->find($student->id))->not->toBeNull();
    expect(User::find($userId)?->is_active)->toBeFalse();
});

test('admin dapat menambah guru beserta akun login dan nama bergelar', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->post(route('admin.employees.store'), [
        'nip' => '198501012010011001',
        'nik' => '3516010101850001',
        'nama_lengkap' => 'Budi Santoso',
        'gelar_belakang' => 'S.Pd.',
        'jenis_kelamin' => 'L',
        'tempat_lahir' => 'Mojokerto',
        'tanggal_lahir' => '1985-01-01',
        'jenis_pegawai' => 'guru',
        'status_kepegawaian' => 'pns',
        'jabatan' => 'Guru Matematika',
        'no_hp' => '081298765432',
        'alamat' => 'Jl. Guru No. 2',
        'email' => 'budi.santoso@example.test',
        'is_active' => '1',
    ]);

    $response->assertRedirect(route('admin.employees.index'));
    $response->assertSessionHas('success');

    $employee = EmployeeProfile::where('nip', '198501012010011001')->firstOrFail();
    $user = $employee->user;

    expect($employee->nama_gelar)->toBe('Budi Santoso, S.Pd.');
    expect($user->role)->toBe('guru');
    expect($user->name)->toBe('Budi Santoso, S.Pd.');
    expect($user->is_active)->toBeTrue();
});

test('admin dapat menambah tendik dengan role tendik', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.employees.store'), [
        'nama_lengkap' => 'Siti Nurhaliza',
        'jenis_kelamin' => 'P',
        'jenis_pegawai' => 'tendik',
        'status_kepegawaian' => 'pppk',
        'jabatan' => 'Staf Tata Usaha',
        'email' => 'tendik.baru@example.test',
        'is_active' => '1',
    ])->assertRedirect(route('admin.employees.index'));

    $employee = EmployeeProfile::where('nama_lengkap', 'Siti Nurhaliza')->firstOrFail();

    expect($employee->user->role)->toBe('tendik');
    expect($employee->jenis_pegawai)->toBe('tendik');
});

test('mengaktifkan tahun ajaran otomatis menonaktifkan tahun ajaran lain', function () {
    $admin = User::factory()->admin()->create();
    $lama = AcademicYear::factory()->active()->create(['nama' => '2025/2026']);
    $baru = AcademicYear::factory()->create(['nama' => '2026/2027']);

    $this->actingAs($admin)
        ->post(route('admin.academic-years.activate', $baru))
        ->assertRedirect(route('admin.academic-years.index'));

    expect($baru->fresh()->is_active)->toBeTrue();
    expect($lama->fresh()->is_active)->toBeFalse();
});

test('admin dapat menambah kelas dengan wali kelas guru', function () {
    $admin = User::factory()->admin()->create();
    $year = AcademicYear::factory()->create();
    $guru = EmployeeProfile::factory()->guru()->create();

    $this->actingAs($admin)->post(route('admin.classrooms.store'), [
        'academic_year_id' => $year->id,
        'nama' => '7-A',
        'tingkat' => 7,
        'wali_kelas_id' => $guru->id,
        'kapasitas' => 32,
        'is_active' => '1',
    ])->assertRedirect(route('admin.classrooms.index'));

    $this->assertDatabaseHas('classrooms', [
        'academic_year_id' => $year->id,
        'nama' => '7-A',
        'wali_kelas_id' => $guru->id,
    ]);
});

test('wali kelas harus berasal dari data guru', function () {
    $admin = User::factory()->admin()->create();
    $year = AcademicYear::factory()->create();
    $tendik = EmployeeProfile::factory()->tendik()->create();

    $response = $this->actingAs($admin)->post(route('admin.classrooms.store'), [
        'academic_year_id' => $year->id,
        'nama' => '7-B',
        'tingkat' => 7,
        'wali_kelas_id' => $tendik->id,
        'kapasitas' => 32,
    ]);

    $response->assertSessionHasErrors('wali_kelas_id');
    $this->assertDatabaseMissing('classrooms', ['nama' => '7-B']);
});

test('admin dapat menempatkan siswa ke kelas', function () {
    $admin = User::factory()->admin()->create();
    $year = AcademicYear::factory()->create();
    $classroom = Classroom::factory()->create([
        'academic_year_id' => $year->id,
        'wali_kelas_id' => null,
        'kapasitas' => 2,
    ]);
    $student = StudentProfile::factory()->create();

    $this->actingAs($admin)->post(route('admin.enrollments.store'), [
        'academic_year_id' => $year->id,
        'classroom_id' => $classroom->id,
        'student_id' => $student->id,
    ])->assertRedirect(route('admin.enrollments.index'));

    $this->assertDatabaseHas('class_enrollments', [
        'student_id' => $student->id,
        'classroom_id' => $classroom->id,
        'academic_year_id' => $year->id,
        'status' => 'aktif',
    ]);
});

test('halaman daftar menampilkan data master yang tersimpan', function () {
    $admin = User::factory()->admin()->create();
    $year = AcademicYear::factory()->active()->create(['nama' => '2026/2027']);
    $guru = EmployeeProfile::factory()->guru()->create(['nama_lengkap' => 'Guru Contoh']);
    $classroom = Classroom::factory()->create([
        'academic_year_id' => $year->id,
        'wali_kelas_id' => $guru->id,
        'nama' => '7-A',
    ]);
    $student = StudentProfile::factory()->create(['nama_lengkap' => 'Siswa Contoh']);

    ClassEnrollment::create([
        'student_id' => $student->id,
        'classroom_id' => $classroom->id,
        'academic_year_id' => $year->id,
        'status' => 'aktif',
    ]);

    $this->actingAs($admin)->get(route('admin.students.index'))->assertOk()->assertSee('Siswa Contoh');
    $this->actingAs($admin)->get(route('admin.employees.index'))->assertOk()->assertSee('Guru Contoh');
    $this->actingAs($admin)->get(route('admin.classrooms.index'))->assertOk()->assertSee('7-A');
    $this->actingAs($admin)->get(route('admin.academic-years.index'))->assertOk()->assertSee('2026/2027');
    $this->actingAs($admin)->get(route('admin.enrollments.index'))->assertOk()->assertSee('Siswa Contoh');
});

test('admin dapat membuka halaman edit data master', function () {
    $admin = User::factory()->admin()->create();
    $student = StudentProfile::factory()->create();
    $employee = EmployeeProfile::factory()->guru()->create();
    $year = AcademicYear::factory()->create();
    Semester::factory()->create([
        'academic_year_id' => $year->id,
        'nama' => 'Ganjil',
        'semester_ke' => 1,
    ]);
    $classroom = Classroom::factory()->create([
        'academic_year_id' => $year->id,
        'wali_kelas_id' => $employee->id,
    ]);

    $urls = [
        route('admin.students.edit', $student),
        route('admin.employees.edit', $employee),
        route('admin.academic-years.edit', $year),
        route('admin.classrooms.edit', $classroom),
    ];

    foreach ($urls as $url) {
        $this->actingAs($admin)->get($url)->assertOk();
    }
});

test('admin dapat menambah semester dan mengaktifkan tahun ajarannya', function () {
    $admin = User::factory()->admin()->create();
    $year = AcademicYear::factory()->create(['nama' => '2026/2027']);

    $response = $this->actingAs($admin)->post(route('admin.semesters.store', $year), [
        'academic_year_id' => $year->id,
        'nama' => 'Ganjil',
        'tanggal_mulai' => '2026-07-15',
        'tanggal_akhir' => '2026-12-20',
        'is_active' => '1',
    ]);

    $response->assertRedirect(route('admin.academic-years.edit', $year));

    $this->assertDatabaseHas('semesters', [
        'academic_year_id' => $year->id,
        'nama' => 'Ganjil',
        'semester_ke' => 1,
        'is_active' => true,
    ]);

    expect($year->fresh()->is_active)->toBeTrue();
});

test('mengedit profil pegawai tidak menurunkan role kepala madrasah', function () {
    $admin = User::factory()->admin()->create();
    $kepala = User::factory()->kepalaMadrasah()->create();
    $employee = EmployeeProfile::factory()->guru()->create([
        'user_id' => $kepala->id,
        'nama_lengkap' => 'Syamsuddin',
    ]);

    $this->actingAs($admin)->patch(route('admin.employees.update', $employee), [
        'nama_lengkap' => 'Syamsuddin',
        'gelar_belakang' => 'M.Pd.',
        'jenis_kelamin' => 'L',
        'jenis_pegawai' => 'guru',
        'status_kepegawaian' => 'pns',
        'email' => $kepala->email,
        'is_active' => '1',
    ])->assertRedirect(route('admin.employees.index'));

    expect($kepala->fresh()->role)->toBe('kepala_madrasah');
});

test('kelas yang masih memiliki siswa tidak dapat dihapus', function () {
    $admin = User::factory()->admin()->create();
    $year = AcademicYear::factory()->create();
    $classroom = Classroom::factory()->create([
        'academic_year_id' => $year->id,
        'wali_kelas_id' => null,
    ]);
    $student = StudentProfile::factory()->create();

    ClassEnrollment::create([
        'student_id' => $student->id,
        'classroom_id' => $classroom->id,
        'academic_year_id' => $year->id,
        'status' => 'aktif',
    ]);

    $this->actingAs($admin)
        ->delete(route('admin.classrooms.destroy', $classroom))
        ->assertRedirect(route('admin.classrooms.index'))
        ->assertSessionHas('error');

    expect($classroom->fresh())->not->toBeNull();
});

test('siswa tidak dapat ditempatkan dua kali pada tahun ajaran yang sama', function () {
    $admin = User::factory()->admin()->create();
    $year = AcademicYear::factory()->create();
    $classroom = Classroom::factory()->create([
        'academic_year_id' => $year->id,
        'wali_kelas_id' => null,
    ]);
    $student = StudentProfile::factory()->create();

    ClassEnrollment::create([
        'student_id' => $student->id,
        'classroom_id' => $classroom->id,
        'academic_year_id' => $year->id,
        'status' => 'aktif',
    ]);

    $response = $this->actingAs($admin)->post(route('admin.enrollments.store'), [
        'academic_year_id' => $year->id,
        'classroom_id' => $classroom->id,
        'student_id' => $student->id,
    ]);

    $response->assertSessionHasErrors('student_id');
    expect(ClassEnrollment::where('student_id', $student->id)->count())->toBe(1);
});

test('penempatan siswa ditolak jika kapasitas kelas sudah penuh', function () {
    $admin = User::factory()->admin()->create();
    $year = AcademicYear::factory()->create();
    $classroom = Classroom::factory()->create([
        'academic_year_id' => $year->id,
        'wali_kelas_id' => null,
        'kapasitas' => 1,
    ]);
    $siswaLama = StudentProfile::factory()->create();
    $siswaBaru = StudentProfile::factory()->create();

    ClassEnrollment::create([
        'student_id' => $siswaLama->id,
        'classroom_id' => $classroom->id,
        'academic_year_id' => $year->id,
        'status' => 'aktif',
    ]);

    $response = $this->actingAs($admin)->post(route('admin.enrollments.store'), [
        'academic_year_id' => $year->id,
        'classroom_id' => $classroom->id,
        'student_id' => $siswaBaru->id,
    ]);

    $response->assertSessionHasErrors('classroom_id');
    expect(ClassEnrollment::where('student_id', $siswaBaru->id)->exists())->toBeFalse();
});
