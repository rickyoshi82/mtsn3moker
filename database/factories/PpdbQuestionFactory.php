<?php

namespace Database\Factories;

use App\Models\PpdbExam;
use App\Models\PpdbQuestion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PpdbQuestion>
 */
class PpdbQuestionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ppdb_exam_id' => PpdbExam::factory(),
            'pertanyaan' => fake()->sentence(10).'?',
            'pilihan' => [
                'A' => fake()->words(3, true),
                'B' => fake()->words(3, true),
                'C' => fake()->words(3, true),
                'D' => fake()->words(3, true),
            ],
            'jawaban_benar' => fake()->randomElement(['A', 'B', 'C', 'D']),
            'skor' => 1,
            'urutan' => 1,
        ];
    }
}
