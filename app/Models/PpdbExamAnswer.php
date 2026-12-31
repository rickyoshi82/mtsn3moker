<?php

namespace App\Models;

use Database\Factories\PpdbExamAnswerFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'ppdb_exam_assignment_id',
    'ppdb_question_id',
    'jawaban',
    'is_benar',
    'skor_didapat',
])]
class PpdbExamAnswer extends Model
{
    /** @use HasFactory<PpdbExamAnswerFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_benar' => 'boolean',
            'skor_didapat' => 'integer',
        ];
    }

    /**
     * Relasi ke jadwal tes.
     *
     * @return BelongsTo<PpdbExamAssignment, PpdbExamAnswer>
     */
    public function assignment(): BelongsTo
    {
        return $this->belongsTo(PpdbExamAssignment::class, 'ppdb_exam_assignment_id');
    }

    /**
     * Relasi ke soal.
     *
     * @return BelongsTo<PpdbQuestion, PpdbExamAnswer>
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(PpdbQuestion::class, 'ppdb_question_id');
    }
}
