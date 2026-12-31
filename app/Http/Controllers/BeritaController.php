<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\View\View;

class BeritaController extends Controller
{
    /**
     * Portal berita: daftar seluruh berita yang sudah terbit.
     */
    public function index(): View
    {
        return view('landing.berita-index', [
            'berita' => Berita::query()->terbit()->terbaru()->paginate(9),
        ]);
    }

    /**
     * Halaman detail berita.
     */
    public function show(Berita $berita): View
    {
        abort_unless($berita->isTerbit(), 404);

        return view('landing.berita-show', [
            'berita' => $berita,
            'beritaLain' => Berita::query()
                ->terbit()
                ->whereKeyNot($berita->getKey())
                ->terbaru()
                ->limit(3)
                ->get(),
        ]);
    }
}
