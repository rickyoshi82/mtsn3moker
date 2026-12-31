<?php

namespace App\Http\Requests\CalonSiswa;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DaftarUlangRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nisn' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('ppdb_registrations', 'nisn')->ignore($this->user()->ppdbRegistration?->id),
            ],
            'nik' => ['nullable', 'string', 'max:20'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'agama' => ['required', 'string', 'max:30'],
            'alamat' => ['required', 'string', 'max:1000'],
            'no_hp' => ['required', 'string', 'max:25'],
            'asal_sekolah' => ['required', 'string', 'max:255'],
            'nama_ayah' => ['required', 'string', 'max:255'],
            'pekerjaan_ayah' => ['nullable', 'string', 'max:255'],
            'nama_ibu' => ['required', 'string', 'max:255'],
            'pekerjaan_ibu' => ['nullable', 'string', 'max:255'],
            'no_hp_ortu' => ['required', 'string', 'max:25'],
            'foto' => [$this->user()->ppdbRegistration?->foto_path ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'kk' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:3072'],
            'akta_lahir' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:3072'],
            'ktp_ortu' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:3072'],
        ];
    }

    /**
     * Custom validation messages in Indonesian.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'foto.max' => 'Ukuran Foto 4x6 maksimal 2 MB.',
            'foto.image' => 'Foto 4x6 harus berupa gambar JPG, PNG, atau WEBP.',
            'foto.mimes' => 'Format Foto 4x6 harus JPG, PNG, atau WEBP.',
            'foto.file' => 'Foto 4x6 gagal diunggah. Pastikan ukuran file maksimal 2 MB.',
            'kk.max' => 'Ukuran file Kartu Keluarga (KK) maksimal 3 MB.',
            'kk.mimes' => 'Format Kartu Keluarga (KK) harus PDF, JPG, atau PNG.',
            'kk.file' => 'Kartu Keluarga (KK) gagal diunggah. Pastikan ukuran file maksimal 3 MB.',
            'akta_lahir.max' => 'Ukuran file Akta Kelahiran maksimal 3 MB.',
            'akta_lahir.mimes' => 'Format Akta Kelahiran harus PDF, JPG, atau PNG.',
            'akta_lahir.file' => 'Akta Kelahiran gagal diunggah. Pastikan ukuran file maksimal 3 MB.',
            'ktp_ortu.max' => 'Ukuran file KTP Kedua Orang Tua maksimal 3 MB.',
            'ktp_ortu.mimes' => 'Format KTP Kedua Orang Tua harus PDF, JPG, atau PNG.',
            'ktp_ortu.file' => 'KTP Kedua Orang Tua gagal diunggah. Pastikan ukuran file maksimal 3 MB.',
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
            'nama_lengkap' => 'Nama Lengkap',
            'nisn' => 'NISN',
            'nik' => 'NIK',
            'jenis_kelamin' => 'Jenis Kelamin',
            'tempat_lahir' => 'Tempat Lahir',
            'tanggal_lahir' => 'Tanggal Lahir',
            'agama' => 'Agama',
            'alamat' => 'Alamat',
            'no_hp' => 'Nomor HP',
            'asal_sekolah' => 'Asal Sekolah',
            'nama_ayah' => 'Nama Ayah',
            'pekerjaan_ayah' => 'Pekerjaan Ayah',
            'nama_ibu' => 'Nama Ibu',
            'pekerjaan_ibu' => 'Pekerjaan Ibu',
            'no_hp_ortu' => 'Nomor HP Orang Tua',
            'foto' => 'Foto 4x6',
            'kk' => 'Kartu Keluarga',
            'akta_lahir' => 'Akta Kelahiran',
            'ktp_ortu' => 'KTP Kedua Orang Tua',
        ];
    }
}
