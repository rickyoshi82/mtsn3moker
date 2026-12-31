<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->string('nama', 50); // e.g. "7-A", "7-B", "8-A", "9-C"
            $table->unsignedTinyInteger('tingkat'); // 7, 8, 9
            $table->foreignId('wali_kelas_id')->nullable()->constrained('employee_profiles')->nullOnDelete();
            $table->unsignedSmallInteger('kapasitas')->default(32);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['academic_year_id', 'nama']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classrooms');
    }
};
