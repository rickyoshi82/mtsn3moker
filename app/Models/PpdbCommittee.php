<?php

namespace App\Models;

use Database\Factories\PpdbCommitteeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'jabatan',
    'is_active',
])]
class PpdbCommittee extends Model
{
    /** @use HasFactory<PpdbCommitteeFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relasi ke akun guru yang ditunjuk.
     *
     * @return BelongsTo<User, PpdbCommittee>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope panitia aktif.
     *
     * @param  Builder<PpdbCommittee>  $query
     * @return Builder<PpdbCommittee>
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
