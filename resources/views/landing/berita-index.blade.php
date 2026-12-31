<x-landing-layout>
    <x-slot name="title">Portal Berita</x-slot>
    <x-slot name="description">Berita terbaru seputar kegiatan, prestasi, dan agenda madrasah.</x-slot>
    <x-slot name="brand">MTs Negeri 3 Mojokerto</x-slot>
    <x-slot name="tagline">Membangun generasi Qurani yang cerdas, berakhlak mulia, dan siap berkarya.</x-slot>

    <section class="landing-section">
        <div class="landing-container">
            <div class="landing-section-head">
                <span class="landing-kicker">Portal Berita</span>
                <h1 class="landing-heading">Berita Madrasah</h1>
                <p class="landing-subheading">
                    Kabar terbaru seputar kegiatan pembelajaran, prestasi, dan agenda madrasah.
                </p>
            </div>

            @if($berita->isNotEmpty())
                <div class="landing-news-grid">
                    @foreach($berita as $item)
                        @include('landing.partials.berita-card', ['item' => $item])
                    @endforeach
                </div>

                @if($berita->hasPages())
                    <nav class="landing-pagination" aria-label="Navigasi halaman berita">
                        @if($berita->onFirstPage())
                            <span class="is-disabled">&larr; Sebelumnya</span>
                        @else
                            <a href="{{ $berita->previousPageUrl() }}">&larr; Sebelumnya</a>
                        @endif

                        <span class="landing-pagination-info">
                            Halaman {{ $berita->currentPage() }} dari {{ $berita->lastPage() }}
                        </span>

                        @if($berita->hasMorePages())
                            <a href="{{ $berita->nextPageUrl() }}">Berikutnya &rarr;</a>
                        @else
                            <span class="is-disabled">Berikutnya &rarr;</span>
                        @endif
                    </nav>
                @endif
            @else
                <div class="landing-news-empty">
                    Belum ada berita yang diterbitkan. Kabar kegiatan madrasah akan tampil di sini.
                </div>
            @endif
        </div>
    </section>
</x-landing-layout>
