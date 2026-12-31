<?php

namespace App\Http\Requests\Admin;

use App\Models\Semester;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SemesterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('academic.manage') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Semester|null $semester */
        $semester = $this->route('semester');

        return [
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'nama' => [
                'required',
                Rule::in(['Ganjil', 'Genap']),
                Rule::unique('semesters')
                    ->where(fn ($query) => $query->where('academic_year_id', $this->integer('academic_year_id')))
                    ->ignore($semester?->id),
            ],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_akhir' => ['required', 'date', 'after:tanggal_mulai'],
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
            'nama' => 'Nama Semester',
            'tanggal_mulai' => 'Tanggal Mulai',
            'tanggal_akhir' => 'Tanggal Akhir',
        ];
    }
}
