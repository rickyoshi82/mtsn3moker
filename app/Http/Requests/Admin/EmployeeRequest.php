<?php

namespace App\Http\Requests\Admin;

use App\Models\EmployeeProfile;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('employees.manage') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var EmployeeProfile|null $employee */
        $employee = $this->route('employee');
        $userId = $employee?->user_id;

        return [
            'nip' => ['nullable', 'string', 'max:20', Rule::unique('employee_profiles', 'nip')->ignore($employee?->id)],
            'nik' => ['nullable', 'string', 'max:20'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'gelar_depan' => ['nullable', 'string', 'max:20'],
            'gelar_belakang' => ['nullable', 'string', 'max:20'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'jenis_pegawai' => ['required', Rule::in(['guru', 'tendik'])],
            'status_kepegawaian' => ['required', Rule::in(['pns', 'pppk', 'gtt', 'ptt', 'honor'])],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:25'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'password' => ['nullable', 'string', 'min:8'],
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
            'nip' => 'NIP',
            'nik' => 'NIK',
            'nama_lengkap' => 'Nama Lengkap',
            'gelar_depan' => 'Gelar Depan',
            'gelar_belakang' => 'Gelar Belakang',
            'jenis_kelamin' => 'Jenis Kelamin',
            'tempat_lahir' => 'Tempat Lahir',
            'tanggal_lahir' => 'Tanggal Lahir',
            'jenis_pegawai' => 'Jenis Pegawai',
            'status_kepegawaian' => 'Status Kepegawaian',
            'jabatan' => 'Jabatan',
            'no_hp' => 'Nomor HP',
            'alamat' => 'Alamat',
            'email' => 'Alamat Email',
            'password' => 'Kata Sandi',
        ];
    }
}
