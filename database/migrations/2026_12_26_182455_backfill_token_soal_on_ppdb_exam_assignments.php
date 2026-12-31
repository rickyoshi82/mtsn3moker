<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('ppdb_exam_assignments')
            ->whereNull('token_soal')
            ->orderBy('id')
            ->lazyById()
            ->each(function (object $assignment): void {
                do {
                    $token = Str::upper(Str::random(10));
                } while (DB::table('ppdb_exam_assignments')->where('token_soal', $token)->exists());

                DB::table('ppdb_exam_assignments')
                    ->where('id', $assignment->id)
                    ->update(['token_soal' => $token]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Token yang diisi ulang tidak perlu dikosongkan kembali.
    }
};
