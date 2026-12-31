<?php

namespace App\Models;

use Database\Factories\BeritaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable([
    'judul',
    'slug',
    'ringkasan',
    'isi',
    'gambar_path',
    'tanggal_terbit',
    'is_published',
])]
class Berita extends Model
{
    /** @use HasFactory<BeritaFactory> */
    use HasFactory;

    protected $table = 'berita';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_terbit' => 'date',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Gunakan slug sebagai identitas URL publik dan admin.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Scope berita yang sudah terbit dan siap ditampilkan.
     *
     * @param  Builder<Berita>  $query
     * @return Builder<Berita>
     */
    public function scopeTerbit(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where(function (Builder $query): void {
                $query->whereNull('tanggal_terbit')
                    ->orWhereDate('tanggal_terbit', '<=', today());
            });
    }

    /**
     * Scope pengurutan berita terbaru lebih dulu.
     *
     * @param  Builder<Berita>  $query
     * @return Builder<Berita>
     */
    public function scopeTerbaru(Builder $query): Builder
    {
        return $query->orderByDesc('tanggal_terbit')->orderByDesc('id');
    }

    /**
     * Apakah berita sudah boleh ditampilkan publik.
     */
    public function isTerbit(): bool
    {
        return $this->is_published
            && ($this->tanggal_terbit === null || $this->tanggal_terbit->lte(today()));
    }

    /**
     * URL publik gambar berita.
     */
    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar_path
            ? Storage::disk('public')->url($this->gambar_path)
            : null;
    }

    /**
     * Ringkasan untuk kartu berita, memakai potongan isi bila ringkasan kosong.
     */
    public function getRingkasanTampilAttribute(): string
    {
        if (filled($this->ringkasan)) {
            return (string) $this->ringkasan;
        }

        return Str::limit(strip_tags((string) $this->isi), 150);
    }

    /**
     * Buat slug unik dari judul berita.
     */
    public static function buatSlugUnik(string $judul, ?int $abaikanId = null): string
    {
        $dasar = Str::slug($judul) ?: 'berita';
        $slug = $dasar;
        $nomor = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($abaikanId, fn (Builder $query): Builder => $query->whereKeyNot($abaikanId))
            ->exists()) {
            $slug = $dasar.'-'.$nomor;
            $nomor++;
        }

        return $slug;
    }
}
