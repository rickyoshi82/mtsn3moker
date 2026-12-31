<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Data Calon Siswa — {{ $registration->nama_lengkap }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', sans-serif;
            background:var(--surface-muted);
            color:var(--text-strong);
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .toolbar {
            width: 215mm;
            max-width: calc(100% - 2rem);
            margin: 1rem auto 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .toolbar a {
            font-size: 0.8125rem;
            font-weight: 600;
            color:var(--success-fg);
            text-decoration: none;
        }

        .toolbar button {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            border: none;
            border-radius: 0.5rem;
            padding: 0.55rem 1rem;
            background: oklch(0.50 0.18 160);
            color: #fff;
            font-family: inherit;
            font-size: 0.8125rem;
            font-weight: 600;
            cursor: pointer;
        }

        .paper {
            width: 215mm;
            max-width: calc(100% - 2rem);
            margin: 1rem auto 2rem;
            padding: 12mm 14mm;
            background:var(--surface-card);
            border:1px solid var(--border-strong);
            box-shadow: 0 4px 18px oklch(0.15 0.03 240 / 0.08);
            display: flex;
            flex-direction: column;
            gap: 4.5mm;
        }

        .kop {
            display: flex;
            align-items: center;
            gap: 5mm;
            border-bottom: 1.5pt double oklch(0.25 0.02 240);
            padding-bottom: 3.5mm;
        }

        .kop img {
            width: 27mm;
            height: 27mm;
            object-fit: contain;
            flex-shrink: 0;
        }

        .kop-text {
            flex: 1;
            min-width: 0;
            text-align: center;
        }

        .kop-nama {
            margin: 0;
            font-size: 14pt;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            color:var(--text-strong);
        }

        .kop-alamat {
            margin: 1mm 0 0;
            font-size: 9pt;
            line-height: 1.35;
            color:var(--text-secondary);
        }

        .judul {
            margin: 0;
            text-align: center;
            font-size: 13.5pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            color:var(--text-strong);
        }

        .meta-table {
            border-collapse: collapse;
            font-size: 10.5pt;
            color:var(--text-body);
        }

        .meta-table td {
            padding: 0.8mm 0;
        }

        .meta-table td:first-child {
            padding-right: 4mm;
        }

        .meta-table td:nth-child(2) {
            padding-right: 2.5mm;
        }

        .meta-table td:last-child {
            font-weight: 600;
            color:var(--text-strong);
        }

        .bagian {
            display: flex;
            flex-direction: column;
            gap: 2mm;
        }

        .bagian-judul {
            margin: 0 0 1mm;
            padding-bottom: 1.5mm;
            border-bottom:0.6pt solid var(--border-strong);
            font-size: 10pt;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            color:var(--text-strong);
        }

        .baris {
            display: flex;
            align-items: flex-start;
            gap: 2mm;
        }

        .label {
            flex: 0 0 50mm;
            font-size: 11pt;
            font-weight: 500;
            line-height: 1.35;
            color:var(--text-body);
        }

        .nilai {
            flex: 1 1 auto;
            min-width: 0;
            padding: 0 1.5mm 0.5mm;
            border-bottom:0.6pt solid var(--border-strong);
            font-size: 11pt;
            font-weight: 600;
            line-height: 1.35;
            color:var(--text-strong);
            white-space: pre-line;
            word-break: break-word;
        }

        .identitas {
            display: flex;
            align-items: flex-start;
            gap: 6mm;
        }

        .identitas-data {
            flex: 1 1 auto;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 2mm;
        }

        .foto {
            flex: 0 0 40mm;
            display: flex;
            flex-direction: column;
            gap: 1.5mm;
        }

        .foto-label {
            font-size: 11pt;
            font-weight: 500;
            color:var(--text-body);
        }

        .foto-box {
            width: 40mm;
            height: 60mm;
            border:0.6pt solid var(--border-strong);
            background:var(--surface-card);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .foto-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .foto-kosong {
            padding: 0 2mm;
            text-align: center;
            font-size: 9pt;
            color:var(--text-muted);
        }

        .pernyataan {
            margin: 0;
            font-size: 11pt;
            line-height: 1.55;
            color:var(--text-body);
        }

        .ttd {
            width: 100%;
            max-width: 150mm;
            margin-top: 1mm;
            border-collapse: collapse;
            font-size: 11pt;
            color:var(--text-body);
        }

        .ttd td {
            width: 50%;
            padding: 0;
        }

        .ttd .ttd-ruang {
            padding-top: 22mm;
        }

        .footer-cetak {
            margin-top: auto;
            padding-top: 2mm;
            border-top:0.5pt solid var(--border-strong);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 4mm;
            flex-wrap: wrap;
            font-size: 8pt;
            line-height: 1.35;
            color:var(--text-muted);
        }

        .footer-cetak strong {
            font-weight: 600;
            color:var(--text-body);
        }

        @page {
            size: 215mm 330mm;
            margin: 8mm 10mm;
        }

        @media print {
            html, body {
                width: 215mm;
                background:var(--surface-card) !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .toolbar {
                display: none !important;
            }

            .paper {
                width: auto !important;
                max-width: none !important;
                margin: 0 !important;
                padding: 0 !important;
                border: none !important;
                box-shadow: none !important;
                gap: 4.5mm !important;
                min-height: 313mm !important;
            }

            .bagian, .identitas, .baris, .kop, .ttd, .footer-cetak {
                break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('ppdb.manage.graduation-verifications.show', $registration) }}">&larr; Kembali ke detail verifikasi</a>
        <button type="button" onclick="window.print()">
            <x-pdf-icon />
            Cetak PDF
        </button>
    </div>

    <div class="paper">
        {{-- Kop formulir --}}
        <div class="kop">
            <img src="{{ asset('images/logo-mtsn-3.png') }}" alt="Logo MTsN 3 Mojokerto">
            <div class="kop-text">
                <p class="kop-nama">MTs Negeri 3 Mojokerto</p>
                <p class="kop-alamat">Jl. Pendidikan No.2 Sumbertebu, Kec. Bangsal, Kab. Mojokerto 621381</p>
                <p class="kop-alamat">
                    NPSN : 20582223
                    &middot; Telp. (0321) 321890
                </p>
            </div>
            <img src="{{ asset('images/logo-kemenag.png') }}" alt="Logo Kementerian Agama RI">
        </div>

        <h1 class="judul">Formulir Daftar Ulang Penerimaan Peserta Didik Baru (PPDB)</h1>

        <table class="meta-table">
            <tr>
                <td>Nomor Pendaftaran</td>
                <td>:</td>
                <td>{{ $registration->nomor_pendaftaran }}</td>
            </tr>
            <tr>
                <td>Nama Calon Siswa</td>
                <td>:</td>
                <td>{{ $registration->nama_lengkap }}</td>
            </tr>
        </table>

        {{-- A. Keterangan Calon Siswa --}}
        <div class="bagian">
            <h2 class="bagian-judul">A. Keterangan Calon Siswa</h2>

            <div class="identitas">
                <div class="identitas-data">
                    @foreach([
                        ['label' => 'Nama Lengkap', 'value' => $registration->nama_lengkap ?: '-'],
                        ['label' => 'NISN', 'value' => $registration->nisn ?: '-'],
                        ['label' => 'NIK', 'value' => $registration->nik ?: '-'],
                        ['label' => 'Jenis Kelamin', 'value' => $registration->jenis_kelamin === 'L' ? 'Laki-laki' : ($registration->jenis_kelamin === 'P' ? 'Perempuan' : '-')],
                        ['label' => 'Tempat Lahir', 'value' => $registration->tempat_lahir ?: '-'],
                        ['label' => 'Tanggal Lahir', 'value' => $registration->tanggal_lahir?->translatedFormat('d F Y') ?: '-'],
                        ['label' => 'Agama', 'value' => $registration->agama ?: '-'],
                        ['label' => 'Asal Sekolah', 'value' => $registration->asal_sekolah ?: '-'],
                        ['label' => 'Nomor HP', 'value' => $registration->no_hp ?: '-'],
                        ['label' => 'Email Akun', 'value' => $registration->user?->email ?: '-'],
                        ['label' => 'Alamat Lengkap', 'value' => $registration->alamat ?: '-'],
                    ] as $field)
                        <div class="baris">
                            <span class="label">{{ $field['label'] }} :</span>
                            <span class="nilai">{{ $field['value'] }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="foto">
                    <span class="foto-label">Foto 4x6</span>
                    <div class="foto-box">
                        @if($registration->foto_url)
                            <img src="{{ $registration->foto_url }}" alt="Foto 4x6 {{ $registration->nama_lengkap }}">
                        @else
                            <span class="foto-kosong">Belum ada foto</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- B. Keterangan Orang Tua / Wali --}}
        <div class="bagian">
            <h2 class="bagian-judul">B. Keterangan Orang Tua / Wali</h2>

            @foreach([
                ['label' => 'Nama Ayah', 'value' => $registration->nama_ayah ?: '-'],
                ['label' => 'Pekerjaan Ayah', 'value' => $registration->pekerjaan_ayah ?: '-'],
                ['label' => 'Nama Ibu', 'value' => $registration->nama_ibu ?: '-'],
                ['label' => 'Pekerjaan Ibu', 'value' => $registration->pekerjaan_ibu ?: '-'],
                ['label' => 'Nomor HP Orang Tua', 'value' => $registration->no_hp_ortu ?: '-'],
            ] as $field)
                <div class="baris">
                    <span class="label">{{ $field['label'] }} :</span>
                    <span class="nilai">{{ $field['value'] }}</span>
                </div>
            @endforeach
        </div>

        {{-- C. Dokumen Pendukung --}}
        <div class="bagian">
            <h2 class="bagian-judul">C. Dokumen Pendukung</h2>

            @foreach([
                ['label' => 'Kartu Keluarga (KK)', 'path' => $registration->kk_path],
                ['label' => 'Akta Kelahiran', 'path' => $registration->akta_lahir_path],
                ['label' => 'KTP Kedua Orang Tua', 'path' => $registration->ktp_ortu_path],
            ] as $dokumen)
                <div class="baris">
                    <span class="label">{{ $dokumen['label'] }} :</span>
                    <span class="nilai">{{ $dokumen['path'] ? 'Sudah diunggah' : 'Belum diunggah' }}</span>
                </div>
            @endforeach
        </div>

        {{-- D. Pernyataan --}}
        <div class="bagian">
            <h2 class="bagian-judul">D. Pernyataan</h2>
            <p class="pernyataan">
                Yang bertanda tangan di bawah ini menyatakan bahwa data yang diisikan pada formulir daftar ulang ini
                adalah benar dan dapat dipertanggungjawabkan. Saya bersedia mematuhi ketentuan yang berlaku di madrasah.
            </p>
            <table class="ttd">
                <tr>
                    <td>Orang Tua / Wali</td>
                    <td>Kepala Madrasah</td>
                </tr>
                <tr>
                    <td class="ttd-ruang">{{ $registration->nama_ayah ?: '..............................' }}</td>
                    <td class="ttd-ruang">{{ $kepalaMadrasah->nama_gelar ?? '( .............................. )' }}</td>
                </tr>
            </table>
        </div>

        <footer class="footer-cetak">
            <span>
                Dicetak dari <strong>Sistem PPDB MTs Negeri 3 Mojokerto</strong>
                &middot; No. Pendaftaran: {{ $registration->nomor_pendaftaran }}
            </span>
            <span>
                Dicetak oleh: <strong>{{ $dicetakOleh }}</strong>
                &middot; {{ $dicetakPada }}
            </span>
        </footer>
    </div>
</body>
</html>
