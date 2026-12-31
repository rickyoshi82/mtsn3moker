<?php

namespace Database\Factories;

use App\Models\PpdbCommittee;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PpdbCommittee>
 */
class PpdbCommitteeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->guru(),
            'jabatan' => 'Anggota',
            'is_active' => true,
        ];
    }

    /**
     * Panitia yang tidak aktif.
     */
    public function nonaktif(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
