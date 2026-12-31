<?php

namespace App\Http\Requests\Ppdb;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ExamRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->canManagePpdb() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'mata_pelajaran' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'instruksi' => ['nullable', 'string', 'max:2000'],
            'durasi_menit' => ['required', 'integer', 'min:5', 'max:240'],
            'nilai_minimal' => ['required', 'integer', 'min:0', 'max:100'],
            'acak_soal' => ['sometimes', 'boolean'],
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
            'nama' => 'Nama Tes',
            'mata_pelajaran' => 'Mata Pelajaran',
            'deskripsi' => 'Deskripsi',
            'instruksi' => 'Instruksi',
            'durasi_menit' => 'Durasi (menit)',
            'nilai_minimal' => 'Nilai Minimal',
            'acak_soal' => 'Acak Soal dan Pilihan Jawaban',
        ];
    }
}
