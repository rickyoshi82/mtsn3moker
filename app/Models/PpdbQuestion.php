<?php

namespace App\Models;

use Database\Factories\PpdbQuestionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'ppdb_exam_id',
    'pertanyaan',
    'gambar_path',
    'pilihan',
    'jawaban_benar',
    'skor',
    'urutan',
])]
class PpdbQuestion extends Model
{
    /** @use HasFactory<PpdbQuestionFactory> */
    use HasFactory;

    /**
     * Label pilihan jawaban.
     *
     * @var array<string, string>
     */
    public const LABEL_PILIHAN = ['A', 'B', 'C', 'D'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pilihan' => 'array',
            'skor' => 'integer',
            'urutan' => 'integer',
        ];
    }

    /**
     * URL publik gambar soal.
     */
    public function getGambarUrlAttribute(): ?string
    {
        if ($this->gambar_path === null) {
            return null;
        }

        return Storage::disk('public')->url($this->gambar_path);
    }

    /**
     * Relasi ke paket tes induk.
     *
     * @return BelongsTo<PpdbExam, PpdbQuestion>
     */
    public function exam(): BelongsTo
    {
        return $this->belongsTo(PpdbExam::class, 'ppdb_exam_id');
    }
}
