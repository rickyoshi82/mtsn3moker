<?php

namespace Database\Factories;

use App\Models\LandingPage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LandingPage>
 */
class LandingPageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return LandingPage::KONTEN_BAWAAN;
    }

    /**
     * State pendaftaran PPDB ditutup.
     */
    public function ppdbTutup(): static
    {
        return $this->state(fn (array $attributes): array => [
            'ppdb_status' => 'tutup',
        ]);
    }
}
