<?php

namespace App\Http\Requests\Admin;

use App\Models\Classroom;
use App\Models\StudentProfile;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('students.manage') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var StudentProfile|null $student */
        $student = $this->route('student');
        $userId = $student?->user_id;

        return [
            'nis' => ['required', 'string', 'max:20', Rule::unique('student_profiles', 'nis')->ignore($student?->id)],
            'nisn' => ['nullable', 'string', 'max:20', Rule::unique('student_profiles', 'nisn')->ignore($student?->id)],
            'nik' => ['nullable', 'string', 'max:20'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'agama' => ['required', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'no_hp' => ['nullable', 'string', 'max:25'],
            'nama_ayah' => ['nullable', 'string', 'max:255'],
            'pekerjaan_ayah' => ['nullable', 'string', 'max:255'],
            'nama_ibu' => ['nullable', 'string', 'max:255'],
            'pekerjaan_ibu' => ['nullable', 'string', 'max:255'],
            'no_hp_ortu' => ['nullable', 'string', 'max:25'],
            'status' => ['required', Rule::in(['aktif', 'lulus', 'mutasi_keluar', 'drop_out', 'nonaktif'])],
            'tanggal_masuk' => ['nullable', 'date'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'password' => ['nullable', 'string', 'min:8'],
            'classroom_id' => ['nullable', 'exists:classrooms,id'],
        ];
    }

    /**
     * Validasi tambahan untuk penempatan kelas awal.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (! $this->filled('classroom_id') || $validator->errors()->has('classroom_id')) {
                    return;
                }

                $classroom = Classroom::find($this->integer('classroom_id'));

                if (! $classroom || ! $classroom->is_active) {
                    $validator->errors()->add('classroom_id', 'Kelas yang dipilih tidak aktif.');

                    return;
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
            'nis' => 'NIS',
            'nisn' => 'NISN',
            'nik' => 'NIK',
            'nama_lengkap' => 'Nama Lengkap',
            'jenis_kelamin' => 'Jenis Kelamin',
            'tempat_lahir' => 'Tempat Lahir',
            'tanggal_lahir' => 'Tanggal Lahir',
            'agama' => 'Agama',
            'alamat' => 'Alamat',
            'no_hp' => 'Nomor HP',
            'nama_ayah' => 'Nama Ayah',
            'pekerjaan_ayah' => 'Pekerjaan Ayah',
            'nama_ibu' => 'Nama Ibu',
            'pekerjaan_ibu' => 'Pekerjaan Ibu',
            'no_hp_ortu' => 'Nomor HP Orang Tua',
            'status' => 'Status Siswa',
            'tanggal_masuk' => 'Tanggal Masuk',
            'email' => 'Alamat Email',
            'password' => 'Kata Sandi',
            'classroom_id' => 'Kelas',
        ];
    }
}
