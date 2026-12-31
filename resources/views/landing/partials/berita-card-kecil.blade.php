@php
    /** @var \App\Models\Berita $item */
@endphp

<article class="landing-news-mini">
    <a href="{{ route('berita.show', $item) }}" class="landing-news-mini-link">
        <span class="landing-news-mini-thumb">
            @if($item->gambar_url)
                <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" loading="lazy">
            @else
                <span class="landing-news-mini-placeholder">
                    <x-landing.icon name="book" style="width:1.15rem;height:1.15rem;" />
                </span>
            @endif
        </span>
        <span class="landing-news-mini-body">
            <time class="landing-news-mini-date" datetime="{{ ($item->tanggal_terbit ?? $item->created_at)?->toDateString() }}">
                {{ ($item->tanggal_terbit ?? $item->created_at)?->translatedFormat('d M Y') }}
            </time>
            <span class="landing-news-mini-title">{{ $item->judul }}</span>
            <span class="landing-news-mini-excerpt">{{ \Illuminate\Support\Str::limit($item->ringkasan_tampil, 85) }}</span>
        </span>
    </a>
</article>
