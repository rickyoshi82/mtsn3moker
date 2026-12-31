<?php

namespace App\Http\Requests\Admin;

use App\Models\ClassEnrollment;
use App\Models\Classroom;
use App\Models\StudentProfile;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class EnrollmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('enrollments.manage') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'student_id' => ['required', 'exists:student_profiles,id'],
        ];
    }

    /**
     * Validasi konsistensi kelas, kapasitas, dan penempatan ganda.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $classroom = Classroom::find($this->integer('classroom_id'));
                $student = StudentProfile::find($this->integer('student_id'));

                if (! $classroom || ! $student) {
                    return;
                }

                if ($classroom->academic_year_id !== $this->integer('academic_year_id')) {
                    $validator->errors()->add('classroom_id', 'Kelas tidak termasuk tahun ajaran yang dipilih.');
                }

                if (! $classroom->is_active) {
                    $validator->errors()->add('classroom_id', 'Kelas yang dipilih tidak aktif.');
                }

                if ($student->status !== 'aktif') {
                    $validator->errors()->add('student_id', 'Hanya siswa berstatus aktif yang dapat ditempatkan.');
                }

                $sudahDitempatkan = ClassEnrollment::query()
                    ->where('student_id', $student->id)
                    ->where('academic_year_id', $this->integer('academic_year_id'))
                    ->exists();

                if ($sudahDitempatkan) {
                    $validator->errors()->add('student_id', 'Siswa sudah ditempatkan pada tahun ajaran ini.');
                }

                $terisi = $classroom->enrollments()->where('status', 'aktif')->count();

                if ($terisi >= $classroom->kapasitas) {
                    $validator->errors()->add('classroom_id', 'Kapasitas kelas yang dipilih sudah penuh.');
                }
            },
        ];
    }

    /**
     * Custom attribute names in Indonesian.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'academic_year_id' => 'Tahun Ajaran',
            'classroom_id' => 'Kelas',
            'student_id' => 'Siswa',
        ];
    }
}
