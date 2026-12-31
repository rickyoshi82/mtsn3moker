<?php

namespace App\Http\Requests\Ppdb;

use App\Models\PpdbQuestion;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class QuestionRequest extends FormRequest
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
            'pertanyaan' => ['required', 'string', 'max:5000'],
            'gambar' => ['nullable', 'image', 'max:2048'],
            'pilihan' => ['required', 'array'],
            'pilihan.A' => ['required', 'string', 'max:500'],
            'pilihan.B' => ['required', 'string', 'max:500'],
            'pilihan.C' => ['required', 'string', 'max:500'],
            'pilihan.D' => ['required', 'string', 'max:500'],
            'jawaban_benar' => ['required', Rule::in(PpdbQuestion::LABEL_PILIHAN)],
            'skor' => ['required', 'integer', 'min:1', 'max:100'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:1000'],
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
            'pertanyaan' => 'Pertanyaan',
            'gambar' => 'Gambar Soal',
            'pilihan.A' => 'Pilihan A',
            'pilihan.B' => 'Pilihan B',
            'pilihan.C' => 'Pilihan C',
            'pilihan.D' => 'Pilihan D',
            'jawaban_benar' => 'Jawaban Benar',
            'skor' => 'Skor',
            'urutan' => 'Urutan',
        ];
    }
}
