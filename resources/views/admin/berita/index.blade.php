<x-app-layout>
    <x-slot name="title">Portal Berita</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Portal Berita</h1>
            <p class="page-subtitle">Berita kegiatan madrasah yang tampil di halaman beranda dan portal berita publik.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem;">
        <div class="card">
            <div class="card-body" style="display:flex; justify-content:flex-end;">
                <a href="{{ route('admin.berita.create') }}" class="btn btn-primary">
                    <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Tambah Berita
                </a>
            </div>
        </div>

        @if($berita->isEmpty())
            <div class="card">
                <div class="card-body" style="padding:3rem; text-align:center;">
                    <p style="font-weight:700; color:var(--text-body);">Belum ada berita.</p>
                    <p style="font-size:0.875rem; color:var(--text-muted); margin-top:0.35rem;">Tambahkan berita kegiatan madrasah agar tampil di halaman beranda dan portal berita.</p>
                </div>
            </div>
        @else
            <div class="card">
                <div style="overflow-x:auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Gambar</th>
                                <th>Judul Berita</th>
                                <th>Tanggal Terbit</th>
                                <th>Status</th>
                                <th style="text-align:right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($berita as $item)
                                <tr>
                                    <td>
                                        @if($item->gambar_url)
                                            <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" style="width:4.5rem; height:3rem; object-fit:cover; border-radius:0.5rem; border:1px solid var(--border-default);">
                                        @else
                                            <span style="display:grid; place-items:center; width:4.5rem; height:3rem; border-radius:0.5rem; background:var(--success-bg); color:var(--success-fg);">
                                                <x-landing.icon name="book" style="width:1.15rem;height:1.15rem;" />
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span style="font-weight:600; color:var(--text-strong);">{{ $item->judul }}</span>
                                        <span style="display:block; font-size:0.75rem; color:var(--text-muted); max-width:36rem;">{{ \Illuminate\Support\Str::limit($item->ringkasan_tampil, 100) }}</span>
                                    </td>
                                    <td style="white-space:nowrap;">{{ $item->tanggal_terbit?->translatedFormat('d M Y') ?? '-' }}</td>
                                    <td>
                                        @if($item->isTerbit())
                                            <span class="badge" style="background:var(--success-bg); color:var(--success-fg);">Tayang</span>
                                        @elseif($item->is_published)
                                            <span class="badge" style="background:var(--warning-bg); color:var(--warning-fg);">Terjadwal</span>
                                        @else
                                            <span class="badge" style="background:var(--surface-muted); color:var(--text-muted);">Draf</span>
                                        @endif
                                    </td>
                                    <td style="text-align:right; white-space:nowrap;">
                                        @if($item->isTerbit())
                                            <a href="{{ route('berita.show', $item) }}" target="_blank" rel="noopener" class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Lihat</a>
                                        @endif
                                        <a href="{{ route('admin.berita.edit', $item) }}" class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.8125rem; margin-left:{{ $item->isTerbit() ? '0.375rem' : '0' }};">Edit</a>
                                        <form method="POST" action="{{ route('admin.berita.destroy', $item) }}" style="display:inline;" onsubmit="return confirm('Hapus berita {{ addslashes($item->judul) }}?');">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="btn btn-danger" style="padding:0.35rem 0.75rem; font-size:0.8125rem; margin-left:0.375rem;">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
