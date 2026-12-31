<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LandingPageRequest;
use App\Models\AuditLog;
use App\Models\LandingPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    /**
     * Form pengaturan konten halaman beranda.
     */
    public function edit(): View
    {
        return view('admin.landing-page.edit', [
            'landing' => LandingPage::konten(),
        ]);
    }

    /**
     * Perbarui konten halaman beranda.
     */
    public function update(LandingPageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $landing = LandingPage::query()->first() ?? new LandingPage;

        $this->perbaruiGambarHero($request, $landing);
        $this->perbaruiGambarTentang($request, $landing);

        foreach (['stat_siswa', 'stat_guru', 'stat_kelas', 'stat_prestasi'] as $kolom) {
            $data[$kolom] = (int) ($data[$kolom] ?? 0);
        }

        unset(
            $data['hero_image'],
            $data['hapus_hero_image'],
            $data['tentang_image'],
            $data['hapus_tentang_image'],
        );

        $landing->fill($data)->save();

        AuditLog::catat('update_landing_page', $landing, [
            'hero_judul' => $landing->hero_judul,
        ]);

        return redirect()
            ->route('admin.landing-page.edit')
            ->with('success', 'Konten halaman beranda berhasil diperbarui.');
    }

    /**
     * Tangani unggahan atau penghapusan gambar hero.
     */
    private function perbaruiGambarHero(Request $request, LandingPage $landing): void
    {
        if ($request->hasFile('hero_image')) {
            $this->hapusGambar($landing->hero_image_path);
            $landing->hero_image_path = $request->file('hero_image')->store('landing/hero', 'public');
        } elseif ($request->boolean('hapus_hero_image')) {
            $this->hapusGambar($landing->hero_image_path);
            $landing->hero_image_path = null;
        }
    }

    /**
     * Tangani unggahan atau penghapusan gambar bagian tentang madrasah.
     */
    private function perbaruiGambarTentang(Request $request, LandingPage $landing): void
    {
        if ($request->hasFile('tentang_image')) {
            $this->hapusGambar($landing->tentang_image_path);
            $landing->tentang_image_path = $request->file('tentang_image')->store('landing/tentang', 'public');
        } elseif ($request->boolean('hapus_tentang_image')) {
            $this->hapusGambar($landing->tentang_image_path);
            $landing->tentang_image_path = null;
        }
    }

    /**
     * Hapus berkas gambar lama dari disk publik.
     */
    private function hapusGambar(?string $path): void
    {
        if ($path !== null) {
            Storage::disk('public')->delete($path);
        }
    }
}
