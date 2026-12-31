<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BeritaRequest;
use App\Models\AuditLog;
use App\Models\Berita;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BeritaController extends Controller
{
    /**
     * Daftar berita madrasah.
     */
    public function index(): View
    {
        return view('admin.berita.index', [
            'berita' => Berita::query()->terbaru()->get(),
        ]);
    }

    /**
     * Form tambah berita.
     */
    public function create(): View
    {
        return view('admin.berita.create');
    }

    /**
     * Simpan berita baru.
     */
    public function store(BeritaRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Berita::buatSlugUnik($data['judul']);
        $data['tanggal_terbit'] = $data['tanggal_terbit'] ?? today()->toDateString();
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('gambar')) {
            $data['gambar_path'] = $request->file('gambar')->store('berita', 'public');
        }

        unset($data['gambar']);

        $berita = Berita::create($data);

        AuditLog::catat('create_berita', $berita, ['judul' => $berita->judul]);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    /**
     * Form edit berita.
     */
    public function edit(Berita $berita): View
    {
        return view('admin.berita.edit', [
            'berita' => $berita,
        ]);
    }

    /**
     * Perbarui berita.
     */
    public function update(BeritaRequest $request, Berita $berita): RedirectResponse
    {
        $data = $request->validated();

        if ($data['judul'] !== $berita->judul) {
            $data['slug'] = Berita::buatSlugUnik($data['judul'], $berita->id);
        }

        $data['tanggal_terbit'] = $data['tanggal_terbit']
            ?? $berita->tanggal_terbit?->toDateString()
            ?? today()->toDateString();
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('gambar')) {
            if ($berita->gambar_path) {
                Storage::disk('public')->delete($berita->gambar_path);
            }

            $data['gambar_path'] = $request->file('gambar')->store('berita', 'public');
        }

        unset($data['gambar']);

        $berita->update($data);

        AuditLog::catat('update_berita', $berita, ['judul' => $berita->judul]);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    /**
     * Hapus berita beserta gambarnya.
     */
    public function destroy(Request $request, Berita $berita): RedirectResponse
    {
        if ($berita->gambar_path) {
            Storage::disk('public')->delete($berita->gambar_path);
        }

        $judul = $berita->judul;
        $berita->delete();

        AuditLog::catat('delete_berita', null, ['judul' => $judul]);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil dihapus.');
    }
}
