<?php

namespace App\Http\Requests\Admin;

use App\Models\Classroom;
use App\Models\EmployeeProfile;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ClassroomRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('classrooms.manage') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Classroom|null $classroom */
        $classroom = $this->route('classroom');

        return [
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'nama' => [
                'required',
                'string',
                'max:50',
                Rule::unique('classrooms')
                    ->where(fn ($query) => $query->where('academic_year_id', $this->integer('academic_year_id')))
                    ->ignore($classroom?->id),
            ],
            'tingkat' => ['required', 'integer', Rule::in([7, 8, 9])],
            'wali_kelas_id' => ['nullable', 'exists:employee_profiles,id'],
            'kapasitas' => ['required', 'integer', 'min:1', 'max:100'],
        ];
    }

    /**
     * Validasi tambahan agar wali kelas adalah guru.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (! $this->filled('wali_kelas_id') || $validator->errors()->has('wali_kelas_id')) {
                    return;
                }

                $isGuru = EmployeeProfile::query()
                    ->whereKey($this->integer('wali_kelas_id'))
                    ->where('jenis_pegawai', 'guru')
                    ->exists();

                if (! $isGuru) {
                    $validator->errors()->add('wali_kelas_id', 'Wali kelas harus dipilih dari data guru.');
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
            'nama' => 'Nama Kelas',
            'tingkat' => 'Tingkat',
            'wali_kelas_id' => 'Wali Kelas',
            'kapasitas' => 'Kapasitas',
        ];
    }
}
