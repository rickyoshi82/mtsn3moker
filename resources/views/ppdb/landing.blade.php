<x-ppdb-layout>
    <x-slot name="title">Penerimaan Peserta Didik Baru</x-slot>

    {{-- Hero --}}
    <section style="background:linear-gradient(135deg, oklch(0.36 0.13 160), oklch(0.52 0.16 175)); color:white;">
        <div style="max-width:72rem; margin:0 auto; padding:3.5rem 1.5rem 3rem; display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:2.5rem; align-items:center;">
            <div>
                <span class="badge" style="background:oklch(1 0 0 / 0.18); color:white; font-size:0.75rem;">Tahun Ajaran 2027/2028</span>
                <h1 style="font-size:clamp(1.75rem, 4vw, 2.5rem); font-weight:800; line-height:1.15; margin-top:1rem;">Penerimaan Peserta Didik Baru MTs Negeri 3 Mojokerto</h1>
                <p style="font-size:0.9375rem; line-height:1.7; color:oklch(0.97 0.01 160); margin-top:1rem; max-width:38rem;">
                    Daftarkan putra-putri Anda secara online. Setelah pendaftaran diverifikasi panitia, calon siswa
                    akan memperoleh jadwal tes akademik dan dapat mengerjakan tes langsung melalui portal PPDB.
                </p>
                <div style="display:flex; flex-wrap:wrap; gap:0.75rem; margin-top:1.75rem;">
                    <a href="{{ route('ppdb.register') }}" class="btn" style="background:#fff; color:oklch(0.32 0.11 155); font-weight:700;">Mulai Pendaftaran</a>
                    <a href="{{ route('login') }}" class="btn" style="background:oklch(1 0 0 / 0.16); color:white; border:1px solid oklch(1 0 0 / 0.35);">Masuk Portal PPDB</a>
                </div>
            </div>

            <div style="display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:1rem;">
                <div style="background:oklch(1 0 0 / 0.14); border:1px solid oklch(1 0 0 / 0.2); border-radius:1rem; padding:1.25rem;">
                    <p style="font-size:0.75rem; font-weight:700; letter-spacing:0.06em; text-transform:uppercase; color:oklch(0.92 0.03 160);">Total Pendaftar</p>
                    <p style="font-size:2rem; font-weight:800; margin-top:0.35rem;">{{ number_format($jumlahPendaftar, 0, ',', '.') }}</p>
                </div>
                <div style="background:oklch(1 0 0 / 0.14); border:1px solid oklch(1 0 0 / 0.2); border-radius:1rem; padding:1.25rem;">
                    <p style="font-size:0.75rem; font-weight:700; letter-spacing:0.06em; text-transform:uppercase; color:oklch(0.92 0.03 160);">Terverifikasi</p>
                    <p style="font-size:2rem; font-weight:800; margin-top:0.35rem;">{{ number_format($jumlahTerverifikasi, 0, ',', '.') }}</p>
                </div>
                <div style="grid-column:1 / -1; background:oklch(1 0 0 / 0.14); border:1px solid oklch(1 0 0 / 0.2); border-radius:1rem; padding:1.25rem;">
                    <p style="font-size:0.8125rem; font-weight:700;">Tes Akademik Terintegrasi</p>
                    <p style="font-size:0.8125rem; line-height:1.6; color:oklch(0.95 0.02 160); margin-top:0.35rem;">Soal disusun oleh guru panitia PPDB. Tes dapat diakses sesuai jadwal masing-masing calon siswa.</p>
                </div>
            </div>
        </div>
    </section>

    @include('ppdb._live-score')

    <section style="max-width:72rem; margin:0 auto; padding:2.5rem 1.5rem;">
        <h2 style="font-size:1.25rem; font-weight:800; color:var(--text-strong);">Alur Pendaftaran</h2>
        <p style="font-size:0.875rem; color:var(--text-muted); margin-top:0.25rem;">Empat langkah mudah menjadi calon peserta didik baru.</p>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:1rem; margin-top:1.25rem;">
            @foreach([
                ['1', 'Daftar Online', 'Isi formulir pendaftaran dan buat akun portal calon siswa.'],
                ['2', 'Verifikasi Panitia', 'Panitia PPDB memeriksa kelengkapan data pendaftaran Anda.'],
                ['3', 'Jadwal Tes', 'Setelah terverifikasi, panitia menetapkan jadwal tes akademik.'],
                ['4', 'Kerjakan Tes', 'Masuk ke portal sesuai jadwal dan kerjakan tes secara online.'],
            ] as [$nomor, $judul, $deskripsi])
                <div class="card" style="padding:1.25rem;">
                    <span style="display:inline-flex; align-items:center; justify-content:center; width:2rem; height:2rem; border-radius:9999px; background:var(--success-bg); color:var(--success-fg); font-weight:800; font-size:0.875rem;">{{ $nomor }}</span>
                    <h3 style="font-size:0.9375rem; font-weight:700; color:var(--text-strong); margin-top:0.75rem;">{{ $judul }}</h3>
                    <p style="font-size:0.8125rem; line-height:1.6; color:var(--text-muted); margin-top:0.35rem;">{{ $deskripsi }}</p>
                </div>
            @endforeach
        </div>

        <div class="card" style="margin-top:1.5rem; padding:1.25rem 1.5rem; display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
            <div>
                <p style="font-size:0.9375rem; font-weight:700; color:var(--text-strong);">Siap mendaftar?</p>
                <p style="font-size:0.8125rem; color:var(--text-muted); margin-top:0.125rem;">Siapkan email aktif, NISN, dan data asal sekolah.</p>
            </div>
            <a href="{{ route('ppdb.register') }}" class="btn btn-primary">Buat Akun &amp; Daftar</a>
        </div>
    </section>
</x-ppdb-layout>
