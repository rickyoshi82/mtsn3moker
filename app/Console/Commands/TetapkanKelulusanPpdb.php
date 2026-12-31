<?php

namespace App\Console\Commands;

use App\Services\PpdbKelulusanService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('ppdb:tetapkan-kelulusan {--force : Tetapkan walaupun periode belum ditutup}')]
#[Description('Tetapkan kelulusan PPDB otomatis saat periode pendaftaran ditutup.')]
class TetapkanKelulusanPpdb extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(PpdbKelulusanService $kelulusanService): int
    {
        if (! $kelulusanService->bolehDitetapkanOtomatis() && ! $this->option('force')) {
            $this->info('Belum waktunya menetapkan kelulusan atau penetapan sudah dilakukan.');

            return self::SUCCESS;
        }

        if ($kelulusanService->kuota() === null) {
            $this->warn('Kuota PPDB belum diatur.');

            return self::SUCCESS;
        }

        $jumlah = $kelulusanService->tetapkan();

        $this->info("Kelulusan PPDB ditetapkan untuk {$jumlah} calon siswa.");

        return self::SUCCESS;
    }
}
