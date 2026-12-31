@php
    /** @var \App\Models\Berita $item */
@endphp

<article class="landing-news-card">
    <a href="{{ route('berita.show', $item) }}" class="landing-news-media" aria-label="Baca {{ $item->judul }}">
        @if($item->gambar_url)
            <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" loading="lazy">
        @else
            <span class="landing-news-placeholder">
                <x-landing.icon name="book" style="width:1.9rem;height:1.9rem;" />
                <span>Berita Madrasah</span>
            </span>
        @endif
    </a>
    <div class="landing-news-body">
        <time class="landing-news-date" datetime="{{ ($item->tanggal_terbit ?? $item->created_at)?->toDateString() }}">
            {{ ($item->tanggal_terbit ?? $item->created_at)?->translatedFormat('d F Y') }}
        </time>
        <h3>
            <a href="{{ route('berita.show', $item) }}">{{ $item->judul }}</a>
        </h3>
        <p class="landing-news-excerpt">{{ $item->ringkasan_tampil }}</p>
        <a href="{{ route('berita.show', $item) }}" class="landing-news-more">
            Baca selengkapnya
            <span aria-hidden="true">&rarr;</span>
        </a>
    </div>
</article>
