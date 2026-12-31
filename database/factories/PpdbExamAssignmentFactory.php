<?php

namespace Database\Factories;

use App\Models\PpdbExam;
use App\Models\PpdbExamAssignment;
use App\Models\PpdbRegistration;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PpdbExamAssignment>
 */
class PpdbExamAssignmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ppdb_registration_id' => PpdbRegistration::factory()->terverifikasi(),
            'ppdb_exam_id' => PpdbExam::factory()->terbit(),
            'dijadwalkan_mulai' => now()->subHour(),
            'dijadwalkan_selesai' => now()->addHour(),
            'status' => 'terjadwal',
            'created_by' => User::factory()->guru(),
        ];
    }

    /**
     * Jadwal yang sudah selesai dikerjakan.
     */
    public function selesai(float $nilai = 80): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'selesai',
            'started_at' => now()->subMinutes(45),
            'finished_at' => now()->subMinutes(5),
            'nilai' => $nilai,
        ]);
    }
}
