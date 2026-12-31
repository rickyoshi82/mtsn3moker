<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class LandingPageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('landing.manage') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'hero_badge' => ['nullable', 'string', 'max:120'],
            'hero_judul' => ['required', 'string', 'max:160'],
            'hero_deskripsi' => ['nullable', 'string', 'max:1200'],
            'hero_cta_label' => ['nullable', 'string', 'max:60'],
            'hero_cta_url' => ['nullable', 'string', 'max:255'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'hapus_hero_image' => ['nullable', 'boolean'],
            'tentang_judul' => ['nullable', 'string', 'max:160'],
            'tentang_deskripsi' => ['nullable', 'string', 'max:3000'],
            'visi' => ['nullable', 'string', 'max:1000'],
            'misi' => ['nullable', 'string', 'max:3000'],
            'tentang_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'hapus_tentang_image' => ['nullable', 'boolean'],
            'ppdb_judul' => ['nullable', 'string', 'max:160'],
            'ppdb_deskripsi' => ['nullable', 'string', 'max:1500'],
            'ppdb_tahun_ajaran' => ['nullable', 'string', 'max:20'],
            'ppdb_status' => ['required', 'in:buka,tutup'],
            'ppdb_tanggal_buka' => ['nullable', 'date'],
            'ppdb_tanggal_tutup' => ['nullable', 'date'],
            'ppdb_syarat' => ['nullable', 'string', 'max:3000'],
            'ppdb_cta_label' => ['nullable', 'string', 'max:60'],
            'ppdb_daftar_ulang_info' => ['nullable', 'string', 'max:3000'],
            'ppdb_daftar_ulang_mulai' => ['nullable', 'date'],
            'ppdb_daftar_ulang_selesai' => ['nullable', 'date'],
            'stat_siswa' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'stat_guru' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'stat_kelas' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'stat_prestasi' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],
            'maps_url' => ['nullable', 'url', 'max:500'],
            'footer_text' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Validasi tambahan: tanggal tutup tidak boleh sebelum tanggal buka.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $buka = $this->input('ppdb_tanggal_buka');
                $tutup = $this->input('ppdb_tanggal_tutup');

                if ($buka !== null && $tutup !== null && $tutup < $buka) {
                    $validator->errors()->add(
                        'ppdb_tanggal_tutup',
                        'Tanggal tutup tidak boleh lebih awal dari tanggal buka.'
                    );
                }

                $mulai = $this->input('ppdb_daftar_ulang_mulai');
                $selesai = $this->input('ppdb_daftar_ulang_selesai');

                if ($mulai !== null && $selesai !== null && $selesai < $mulai) {
                    $validator->errors()->add(
                        'ppdb_daftar_ulang_selesai',
                        'Tanggal selesai daftar ulang tidak boleh lebih awal dari tanggal mulai.'
                    );
                }
            },
        ];
    }

    /**
     * Custom attribute names in Indonesian.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'hero_badge' => 'Label hero',
            'hero_judul' => 'Judul hero',
            'hero_deskripsi' => 'Deskripsi hero',
            'hero_cta_label' => 'Label tombol hero',
            'hero_cta_url' => 'URL tombol hero',
            'hero_image' => 'Gambar hero',
            'tentang_judul' => 'Judul tentang madrasah',
            'tentang_deskripsi' => 'Deskripsi tentang madrasah',
            'visi' => 'Visi',
            'misi' => 'Misi',
            'tentang_image' => 'Gambar tentang madrasah',
            'ppdb_judul' => 'Judul PPDB',
            'ppdb_deskripsi' => 'Deskripsi PPDB',
            'ppdb_tahun_ajaran' => 'Tahun ajaran PPDB',
            'ppdb_status' => 'Status PPDB',
            'ppdb_tanggal_buka' => 'Tanggal buka PPDB',
            'ppdb_tanggal_tutup' => 'Tanggal tutup PPDB',
            'ppdb_syarat' => 'Syarat PPDB',
            'ppdb_cta_label' => 'Label tombol PPDB',
            'ppdb_daftar_ulang_info' => 'Informasi daftar ulang',
            'ppdb_daftar_ulang_mulai' => 'Tanggal mulai daftar ulang',
            'ppdb_daftar_ulang_selesai' => 'Tanggal selesai daftar ulang',
            'stat_siswa' => 'Jumlah siswa',
            'stat_guru' => 'Jumlah guru',
            'stat_kelas' => 'Jumlah kelas',
            'stat_prestasi' => 'Jumlah prestasi',
            'facebook_url' => 'URL Facebook',
            'instagram_url' => 'URL Instagram',
            'youtube_url' => 'URL YouTube',
            'maps_url' => 'URL peta lokasi',
            'footer_text' => 'Teks footer',
        ];
    }
}
