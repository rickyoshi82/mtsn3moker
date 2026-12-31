<x-landing-layout>
    <x-slot name="title">{{ $berita->judul }}</x-slot>
    <x-slot name="description">{{ \Illuminate\Support\Str::limit($berita->ringkasan_tampil, 155) }}</x-slot>
    <x-slot name="brand">MTs Negeri 3 Mojokerto</x-slot>
    <x-slot name="tagline">Membangun generasi Qurani yang cerdas, berakhlak mulia, dan siap berkarya.</x-slot>

    <section class="landing-section">
        <div class="landing-container">
            <article class="landing-article">
                <a href="{{ route('berita.index') }}" class="landing-article-back">&larr; Kembali ke Portal Berita</a>

                <span class="landing-kicker">Berita Madrasah</span>
                <h1 class="landing-article-title">{{ $berita->judul }}</h1>
                <p class="landing-article-meta">
                    <time datetime="{{ ($berita->tanggal_terbit ?? $berita->created_at)?->toDateString() }}">
                        {{ ($berita->tanggal_terbit ?? $berita->created_at)?->translatedFormat('d F Y') }}
                    </time>
                </p>

                @if($berita->gambar_url)
                    <figure class="landing-article-media">
                        <img src="{{ $berita->gambar_url }}" alt="{{ $berita->judul }}">
                    </figure>
                @endif

                @if(filled($berita->ringkasan))
                    <p class="landing-article-lead">{{ $berita->ringkasan }}</p>
                @endif

                <div class="landing-article-body">
                    {!! nl2br(e($berita->isi)) !!}
                </div>
            </article>

            @if($beritaLain->isNotEmpty())
                <div style="margin-top:3.5rem;">
                    <div class="landing-section-head">
                        <span class="landing-kicker">Berita Lainnya</span>
                        <h2 class="landing-heading" style="font-size:1.65rem;">Kabar Terbaru Lainnya</h2>
                    </div>

                    <div class="landing-news-grid">
                        @foreach($beritaLain as $item)
                            @include('landing.partials.berita-card', ['item' => $item])
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-landing-layout>
