<?php

use App\Models\AcademicYear;
use App\Models\ClassEnrollment;
use App\Models\Classroom;
use App\Models\EmployeeProfile;
use App\Models\Semester;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\QueryException;

test('academic year has semesters, classrooms, and can get current', function () {
    $year = AcademicYear::factory()->active()->create(['nama' => '2026/2027']);
    $semester = Semester::factory()->active()->create([
        'academic_year_id' => $year->id,
        'nama' => 'Ganjil',
    ]);
    $classroom = Classroom::factory()->create([
        'academic_year_id' => $year->id,
        'nama' => '7-A',
    ]);

    expect(AcademicYear::current()?->id)->toBe($year->id);
    expect(Semester::current()?->id)->toBe($semester->id);
    expect($year->semesters)->toHaveCount(1);
    expect($year->classrooms)->toHaveCount(1);
    expect($semester->academicYear->id)->toBe($year->id);
});

test('employee profile associates with user and can get nama gelar', function () {
    $user = User::factory()->guru()->create(['name' => 'Ahmad Fauzi']);
    $employee = EmployeeProfile::factory()->create([
        'user_id' => $user->id,
        'nama_lengkap' => 'Ahmad Fauzi',
        'gelar_belakang' => 'S.Pd.',
        'jenis_pegawai' => 'guru',
    ]);

    expect($employee->nama_gelar)->toBe('Ahmad Fauzi, S.Pd.');
    expect($user->employeeProfile->id)->toBe($employee->id);
    expect(EmployeeProfile::guru()->count())->toBeGreaterThanOrEqual(1);
});

test('student profile belongs to user and can be enrolled in classroom', function () {
    $user = User::factory()->siswa()->create(['name' => 'Rizky']);
    $year = AcademicYear::factory()->active()->create();
    $classroom = Classroom::factory()->create(['academic_year_id' => $year->id]);
    $student = StudentProfile::factory()->create(['user_id' => $user->id]);

    $enrollment = ClassEnrollment::create([
        'student_id' => $student->id,
        'classroom_id' => $classroom->id,
        'academic_year_id' => $year->id,
        'status' => 'aktif',
    ]);

    expect($student->currentEnrollment?->id)->toBe($enrollment->id);
    expect($classroom->students)->toHaveCount(1);
    expect($classroom->students->first()->id)->toBe($student->id);
});

test('student cannot have duplicate active enrollment in same academic year', function () {
    $year = AcademicYear::factory()->create();
    $class1 = Classroom::factory()->create(['academic_year_id' => $year->id, 'nama' => '7-A']);
    $class2 = Classroom::factory()->create(['academic_year_id' => $year->id, 'nama' => '7-B']);
    $student = StudentProfile::factory()->create();

    ClassEnrollment::create([
        'student_id' => $student->id,
        'classroom_id' => $class1->id,
        'academic_year_id' => $year->id,
        'status' => 'aktif',
    ]);

    expect(fn () => ClassEnrollment::create([
        'student_id' => $student->id,
        'classroom_id' => $class2->id,
        'academic_year_id' => $year->id,
        'status' => 'aktif',
    ]))->toThrow(QueryException::class);
});
