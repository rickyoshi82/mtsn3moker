<?php

namespace App\Http\Requests\Ppdb;

use App\Models\PpdbExam;
use App\Models\PpdbExamAssignment;
use App\Models\PpdbRegistration;
use App\Services\PpdbScheduleService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;

class AssignmentRequest extends FormRequest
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
            'ppdb_registration_ids' => ['nullable', 'array', 'min:1', 'required_without:ppdb_registration_id'],
            'ppdb_registration_ids.*' => ['integer', 'distinct', 'exists:ppdb_registrations,id'],
            'ppdb_registration_id' => ['nullable', 'integer', 'required_without:ppdb_registration_ids', 'exists:ppdb_registrations,id'],
            'ppdb_exam_id' => ['required', 'exists:ppdb_exams,id'],
            'dijadwalkan_mulai' => ['required', 'date'],
            'dijadwalkan_selesai' => ['required', 'date', 'after:dijadwalkan_mulai'],
        ];
    }

    /**
     * ID pendaftaran yang dipilih, mendukung satu atau banyak calon siswa.
     *
     * @return array<int, int>
     */
    public function registrationIds(): array
    {
        $ids = $this->input('ppdb_registration_ids', []);

        if (! is_array($ids)) {
            $ids = [];
        }

        if ($this->filled('ppdb_registration_id')) {
            $ids[] = $this->input('ppdb_registration_id');
        }

        return collect($ids)
            ->filter(fn ($id): bool => filter_var($id, FILTER_VALIDATE_INT) !== false)
            ->map(fn ($id): int => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Validasi tambahan status pendaftaran, paket tes, dan kuota harian.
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

                $registrationIds = $this->registrationIds();
                $pakaiArray = $this->has('ppdb_registration_ids');
                $kunciRegistrasi = $pakaiArray ? 'ppdb_registration_ids' : 'ppdb_registration_id';
                $registrations = PpdbRegistration::query()
                    ->whereIn('id', $registrationIds)
                    ->get()
                    ->keyBy('id');

                foreach ($registrationIds as $registrationId) {
                    if (! $registrations->get($registrationId)?->isTerverifikasi()) {
                        $validator->errors()->add($kunciRegistrasi, 'Pendaftaran calon siswa belum diverifikasi.');
                        break;
                    }
                }

                $exam = PpdbExam::withCount('questions')->find($this->integer('ppdb_exam_id'));

                if (! $exam?->isTerbit()) {
                    $validator->errors()->add('ppdb_exam_id', 'Paket tes belum diterbitkan.');
                } elseif ($exam->questions_count === 0) {
                    $validator->errors()->add('ppdb_exam_id', 'Paket tes belum memiliki soal.');
                } elseif ($registrationIds !== []) {
                    $bentrok = PpdbExamAssignment::query()
                        ->where('ppdb_exam_id', $exam->id)
                        ->whereIn('ppdb_registration_id', $registrationIds)
                        ->pluck('ppdb_registration_id')
                        ->map(fn ($id): int => (int) $id)
                        ->unique()
                        ->all();

                    if ($bentrok !== []) {
                        $nama = $registrations
                            ->only($bentrok)
                            ->sortBy('nama_lengkap')
                            ->pluck('nama_lengkap')
                            ->implode(', ');

                        $validator->errors()->add(
                            $pakaiArray ? 'ppdb_registration_ids' : 'ppdb_exam_id',
                            'Calon siswa berikut sudah dijadwalkan untuk paket tes ini: '.$nama.'.',
                        );
                    }
                }

                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $tanggalMulai = Carbon::parse((string) $this->input('dijadwalkan_mulai'));
                $schedule = app(PpdbScheduleService::class);

                if (! $schedule->masihTersediaUntukBanyak($tanggalMulai, $registrationIds)) {
                    $jumlahBaru = $schedule->jumlahBaruPadaTanggal($tanggalMulai, $registrationIds);

                    $validator->errors()->add(
                        'dijadwalkan_mulai',
                        $jumlahBaru <= 0
                            ? $schedule->pesanKuotaPenuh($tanggalMulai)
                            : $schedule->pesanKuotaTidakCukup($tanggalMulai, $jumlahBaru),
                    );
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
            'ppdb_registration_id' => 'Calon Siswa',
            'ppdb_registration_ids' => 'Calon Siswa',
            'ppdb_registration_ids.*' => 'Calon Siswa',
            'ppdb_exam_id' => 'Paket Tes',
            'dijadwalkan_mulai' => 'Jadwal Mulai',
            'dijadwalkan_selesai' => 'Jadwal Selesai',
        ];
    }
}
