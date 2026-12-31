<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'hero_badge',
    'hero_judul',
    'hero_deskripsi',
    'hero_cta_label',
    'hero_cta_url',
    'hero_image_path',
    'tentang_judul',
    'tentang_deskripsi',
    'visi',
    'misi',
    'tentang_image_path',
    'ppdb_judul',
    'ppdb_deskripsi',
    'ppdb_tahun_ajaran',
    'ppdb_status',
    'ppdb_kuota',
    'ppdb_kelulusan_ditetapkan_at',
    'ppdb_pengumuman_kelulusan_pada',
    'ppdb_daftar_ulang_info',
    'ppdb_daftar_ulang_mulai',
    'ppdb_daftar_ulang_selesai',
    'ppdb_tanggal_buka',
    'ppdb_tanggal_tutup',
    'ppdb_syarat',
    'ppdb_cta_label',
    'stat_siswa',
    'stat_guru',
    'stat_kelas',
    'stat_prestasi',
    'facebook_url',
    'instagram_url',
    'youtube_url',
    'maps_url',
    'footer_text',
])]
class LandingPage extends Model
{
    /** @use HasFactory<LandingPageFactory> */
    use HasFactory;

    /**
     * Konten bawaan halaman beranda saat admin belum menyimpan pengaturan.
     *
     * @var array<string, mixed>
     */
    public const KONTEN_BAWAAN = [
        'hero_badge' => 'Madrasah Negeri Unggulan di Mojokerto',
        'hero_judul' => 'Tumbuh Cerdas, Berakhlak Mulia, Siap Berkarya',
        'hero_deskripsi' => 'Selamat datang di MTs Negeri 3 Mojokerto. Kami menghadirkan pembelajaran yang hangat, sarana modern, dan pembinaan karakter islami agar setiap anak tumbuh menjadi generasi yang percaya diri dan berprestasi.',
        'hero_cta_label' => 'Daftar PPDB Online',
        'hero_cta_url' => null,
        'tentang_judul' => 'Madrasah yang Menumbuhkan Potensi Setiap Anak',
        'tentang_deskripsi' => 'MTs Negeri 3 Mojokerto adalah madrasah negeri yang memadukan kurikulum nasional dengan penguatan nilai-nilai keislaman. Dengan guru-guru berpengalaman, lingkungan belajar yang nyaman, dan beragam kegiatan ekstrakurikuler, kami mendampingi siswa untuk berkembang secara akademik, sosial, dan spiritual.',
        'visi' => 'Terwujudnya generasi Qurani yang cerdas, berakhlak mulia, mandiri, dan berwawasan global.',
        'misi' => "Menyelenggarakan pembelajaran yang aktif, kreatif, dan menyenangkan.\nMenanamkan nilai-nilai keislaman dalam kehidupan sehari-hari.\nMengembangkan potensi akademik dan non-akademik setiap siswa.\nMembangun lingkungan madrasah yang bersih, aman, dan ramah anak.\nMenyiapkan lulusan yang siap melanjutkan pendidikan ke jenjang yang lebih tinggi.",
        'ppdb_judul' => 'Penerimaan Peserta Didik Baru',
        'ppdb_deskripsi' => 'Pendaftaran calon siswa baru dibuka secara online. Setelah data diverifikasi panitia, calon siswa akan memperoleh jadwal tes akademik dan dapat mengerjakan tes melalui portal PPDB.',
        'ppdb_tahun_ajaran' => '2027/2028',
        'ppdb_status' => 'buka',
        'ppdb_tanggal_buka' => null,
        'ppdb_tanggal_tutup' => null,
        'ppdb_syarat' => "Lulusan SD/MI atau sederajat.\nBerusia maksimal 15 tahun pada awal tahun ajaran baru.\nMengisi formulir pendaftaran secara online.\nMengunggah/ melengkapi dokumen yang diminta panitia.\nMengikuti tes akademik sesuai jadwal yang ditetapkan.",
        'ppdb_cta_label' => 'Daftar Sekarang',
        'stat_siswa' => 720,
        'stat_guru' => 48,
        'stat_kelas' => 24,
        'stat_prestasi' => 36,
        'footer_text' => 'Membangun generasi Qurani yang cerdas, berakhlak mulia, dan siap berkarya.',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ppdb_tanggal_buka' => 'date',
            'ppdb_tanggal_tutup' => 'date',
            'ppdb_kuota' => 'integer',
            'ppdb_kelulusan_ditetapkan_at' => 'datetime',
            'ppdb_pengumuman_kelulusan_pada' => 'datetime',
            'ppdb_daftar_ulang_mulai' => 'date',
            'ppdb_daftar_ulang_selesai' => 'date',
            'stat_siswa' => 'integer',
            'stat_guru' => 'integer',
            'stat_kelas' => 'integer',
            'stat_prestasi' => 'integer',
        ];
    }

    /**
     * Ambil konten landing page (selalu satu baris), lengkapi dengan nilai bawaan.
     */
    public static function konten(): self
    {
        return self::query()->first() ?? new self(self::KONTEN_BAWAAN);
    }

    /**
     * Apakah pendaftaran PPDB sedang dibuka.
     */
    public function ppdbDibuka(): bool
    {
        return $this->ppdb_status === 'buka';
    }

    /**
     * Waktu penutupan PPDB (akhir hari tanggal tutup).
     */
    public function ppdbTutupPada(): ?Carbon
    {
        return $this->ppdb_tanggal_tutup?->copy()->endOfDay();
    }

    /**
     * Apakah hasil kelulusan sudah boleh diumumkan ke calon siswa/publik.
     */
    public function pengumumanSudahDiumumkan(): bool
    {
        return $this->ppdb_pengumuman_kelulusan_pada === null
            || now()->greaterThanOrEqualTo($this->ppdb_pengumuman_kelulusan_pada);
    }

    /**
     * Apakah periode daftar ulang sedang berlangsung.
     * Bila rentang tanggal tidak diatur, daftar ulang selalu dibuka.
     */
    public function daftarUlangDibuka(): bool
    {
        $hariIni = now()->startOfDay();

        if ($this->ppdb_daftar_ulang_mulai !== null && $hariIni->lessThan($this->ppdb_daftar_ulang_mulai)) {
            return false;
        }

        if ($this->ppdb_daftar_ulang_selesai !== null && $hariIni->greaterThan($this->ppdb_daftar_ulang_selesai->copy()->endOfDay())) {
            return false;
        }

        return true;
    }

    /**
     * Ubah teks misi menjadi daftar baris.
     *
     * @return array<int, string>
     */
    public function daftarMisi(): array
    {
        return $this->pecahBaris($this->misi);
    }

    /**
     * Ubah teks syarat PPDB menjadi daftar baris.
     *
     * @return array<int, string>
     */
    public function daftarSyarat(): array
    {
        return $this->pecahBaris($this->ppdb_syarat);
    }

    /**
     * URL gambar hero (unggahan admin atau ilustrasi bawaan).
     */
    public function getHeroImageUrlAttribute(): string
    {
        return $this->hero_image_path !== null
            ? Storage::disk('public')->url($this->hero_image_path)
            : asset('images/landing/hero-school.svg');
    }

    /**
     * URL gambar bagian tentang madrasah.
     */
    public function getTentangImageUrlAttribute(): string
    {
        return $this->tentang_image_path !== null
            ? Storage::disk('public')->url($this->tentang_image_path)
            : asset('images/landing/classroom.svg');
    }

    /**
     * Pecah teks multi-baris menjadi array tanpa baris kosong.
     *
     * @return array<int, string>
     */
    private function pecahBaris(?string $teks): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $teks))
            ->map(fn (string $baris): string => trim($baris))
            ->filter()
            ->values()
            ->all();
    }
}
