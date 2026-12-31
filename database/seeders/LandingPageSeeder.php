<?php

namespace Database\Seeders;

use App\Models\LandingPage;
use Illuminate\Database\Seeder;

class LandingPageSeeder extends Seeder
{
    /**
     * Isi konten awal halaman beranda.
     */
    public function run(): void
    {
        LandingPage::firstOrCreate([], LandingPage::KONTEN_BAWAAN);
    }
}
