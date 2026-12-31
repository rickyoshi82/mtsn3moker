<?php

namespace Database\Factories;

use App\Models\PpdbExamAnswer;
use App\Models\PpdbExamAssignment;
use App\Models\PpdbQuestion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PpdbExamAnswer>
 */
class PpdbExamAnswerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ppdb_exam_assignment_id' => PpdbExamAssignment::factory(),
            'ppdb_question_id' => PpdbQuestion::factory(),
            'jawaban' => fake()->randomElement(['A', 'B', 'C', 'D']),
            'is_benar' => fake()->boolean(),
            'skor_didapat' => fake()->numberBetween(0, 1),
        ];
    }
}
