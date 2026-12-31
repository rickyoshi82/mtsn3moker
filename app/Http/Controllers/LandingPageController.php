<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\LandingPage;
use App\Models\PpdbRegistration;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    /**
     * Halaman beranda publik madrasah.
     */
    public function index(): View
    {
        return view('landing.index', [
            'landing' => LandingPage::konten(),
            'berita' => Berita::query()->terbit()->terbaru()->limit(6)->get(),
            'jumlahPendaftar' => PpdbRegistration::query()->count(),
            'jumlahTerverifikasi' => PpdbRegistration::query()->terverifikasi()->count(),
        ]);
    }
}
