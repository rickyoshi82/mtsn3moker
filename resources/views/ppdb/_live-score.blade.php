<section id="live-score" style="max-width:72rem; margin:0 auto; padding:2.5rem 1.5rem;">
    <div class="card" style="overflow:hidden;">
        <div style="padding:1.25rem 1.5rem; border-bottom:1px solid var(--border-subtle);">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                <h2 style="font-size:1.25rem; font-weight:800; color:var(--text-strong);">Live Score PPDB</h2>
                <span style="display:inline-flex; align-items:center; gap:0.4rem; font-size:0.75rem; font-weight:800; letter-spacing:0.06em; color:var(--success-fg);">
                    <span style="width:0.5rem; height:0.5rem; border-radius:9999px; background:oklch(0.62 0.17 150); box-shadow:0 0 0 4px oklch(0.92 0.08 150);"></span>
                    LIVE
                </span>
            </div>

            <p style="font-size:0.8125rem; color:var(--text-muted); margin-top:0.25rem;">
                Akumulasi nilai seluruh tes yang sudah diselesaikan oleh masing-masing calon siswa.
                @if($pengumumanAt ?? null)
                    Pengumuman kelulusan: <strong>{{ $pengumumanAt->translatedFormat('d M Y, H:i') }} WIB</strong>.
                @endif
            </p>
        </div>

        <div style="display:flex; align-items:center; justify-content:flex-end; gap:0.75rem; flex-wrap:wrap; padding:0.5rem 1.5rem; border-bottom:1px solid var(--border-subtle);">
            <p id="live-score-search-info" role="status" aria-live="polite" style="min-height:0.875rem; font-size:0.6875rem; font-weight:600; color:var(--text-muted); text-align:right;"></p>
            <input
                id="live-score-search"
                type="search"
                class="form-input"
                placeholder="Cari nama atau no. pendaftaran"
                aria-label="Cari calon siswa"
                autocomplete="off"
                aria-controls="live-score-body"
                style="width:14rem; max-width:100%; padding:0.4rem 0.7rem; font-size:0.8125rem;"
            >
        </div>

        <div style="overflow-x:auto; max-height:32rem; overflow-y:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width:4.5rem;">Peringkat</th>
                        <th>Calon Siswa</th>
                        <th>Tes Selesai</th>
                        <th>Nilai Akumulasi</th>
                        <th>Asal Sekolah</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="live-score-body" aria-live="polite">
                    @forelse($liveScores as $score)
                        <tr>
                            <td>
                                @if($score['peringkat'] <= 3)
                                    <span class="badge" style="background:var(--warning-bg); color:var(--warning-fg); font-weight:800;">#{{ $score['peringkat'] }}</span>
                                @else
                                    <span style="font-weight:700; color:var(--text-muted);">{{ $score['peringkat'] }}</span>
                                @endif
                            </td>
                            <td>
                                <p style="font-weight:700; color:var(--text-strong);">{{ $score['nama_lengkap'] }}</p>
                                <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">{{ $score['nomor_pendaftaran'] }}</p>
                            </td>
                            <td style="font-size:0.8125rem;">{{ $score['jumlah_tes'] }} tes</td>
                            <td style="font-weight:800;">{{ number_format($score['total_nilai'], 2, ',', '.') }}</td>
                            <td style="font-size:0.8125rem;">{{ $score['asal_sekolah'] ?: '-' }}</td>
                            <td>
                                @if(! $pengumumanSudahDiumumkan)
                                    <span class="badge" style="background:var(--surface-muted); color:var(--text-muted);">Menunggu pengumuman</span>
                                @elseif($score['status_kelulusan'] === 'lolos')
                                    <span class="badge" style="background:var(--success-bg); color:var(--success-fg);">Lolos</span>
                                @elseif($score['status_kelulusan'] === 'tidak_lolos')
                                    <span class="badge" style="background:var(--danger-bg); color:var(--danger-fg);">Tidak Lolos</span>
                                @else
                                    <span class="badge" style="background:var(--surface-muted); color:var(--text-muted);">Menunggu penetapan</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding:2.5rem; text-align:center; color:var(--text-muted);">Belum ada nilai tes yang masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="padding:0.75rem 1.5rem; border-top:1px solid var(--border-subtle); display:flex; align-items:center; justify-content:space-between; gap:0.75rem; flex-wrap:wrap; font-size:0.75rem; color:var(--text-muted);">
            <span>Diperbarui otomatis setiap 30 detik.</span>
            <span id="live-score-updated">Terakhir: {{ $liveScoreDiperbarui->translatedFormat('d M Y, H:i:s') }} WIB</span>
        </div>
    </div>
</section>

@push('scripts')
    <script>
        (() => {
            const body = document.getElementById('live-score-body');
            const updated = document.getElementById('live-score-updated');
            const searchInput = document.getElementById('live-score-search');
            const searchInfo = document.getElementById('live-score-search-info');

            if (!body) {
                return;
            }

            const endpoint = @json(route('ppdb.live-score'));
            let sudahDiumumkan = @json($pengumumanSudahDiumumkan);
            let semuaSkor = @json($liveScores);
            const nilaiFormatter = new Intl.NumberFormat('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });
            const tanggalFormatter = new Intl.DateTimeFormat('id-ID', {
                day: '2-digit',
                month: 'short',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                timeZone: 'Asia/Jakarta',
            });

            const buatBaris = (score) => {
                const baris = document.createElement('tr');

                const peringkatSel = document.createElement('td');
                const peringkat = document.createElement('span');
                peringkat.textContent = '#' + score.peringkat;

                if (score.peringkat <= 3) {
                    peringkat.className = 'badge';
                    peringkat.style.cssText = 'background:var(--warning-bg); color:var(--warning-fg); font-weight:800;';
                } else {
                    peringkat.style.cssText = 'font-weight:700; color:var(--text-muted);';
                }

                peringkatSel.appendChild(peringkat);
                baris.appendChild(peringkatSel);

                const siswaSel = document.createElement('td');
                const nama = document.createElement('p');
                nama.style.cssText = 'font-weight:700; color:var(--text-strong);';
                nama.textContent = score.nama_lengkap;

                const nomor = document.createElement('p');
                nomor.style.cssText = 'font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;';
                nomor.textContent = score.nomor_pendaftaran;

                siswaSel.appendChild(nama);
                siswaSel.appendChild(nomor);
                baris.appendChild(siswaSel);

                const tesSel = document.createElement('td');
                tesSel.style.fontSize = '0.8125rem';
                tesSel.textContent = score.jumlah_tes + ' tes';
                baris.appendChild(tesSel);

                const nilaiSel = document.createElement('td');
                nilaiSel.style.fontWeight = '800';
                nilaiSel.textContent = nilaiFormatter.format(score.total_nilai);
                baris.appendChild(nilaiSel);

                const sekolahSel = document.createElement('td');
                sekolahSel.style.fontSize = '0.8125rem';
                sekolahSel.textContent = score.asal_sekolah || '-';
                baris.appendChild(sekolahSel);

                const statusSel = document.createElement('td');
                const status = document.createElement('span');
                status.className = 'badge';

                if (!sudahDiumumkan) {
                    status.textContent = 'Menunggu pengumuman';
                    status.style.cssText = 'background:var(--surface-muted); color:var(--text-muted);';
                } else if (score.status_kelulusan === 'lolos') {
                    status.textContent = 'Lolos';
                    status.style.cssText = 'background:var(--success-bg); color:var(--success-fg);';
                } else if (score.status_kelulusan === 'tidak_lolos') {
                    status.textContent = 'Tidak Lolos';
                    status.style.cssText = 'background:var(--danger-bg); color:var(--danger-fg);';
                } else {
                    status.textContent = 'Menunggu penetapan';
                    status.style.cssText = 'background:var(--surface-muted); color:var(--text-muted);';
                }

                statusSel.appendChild(status);
                baris.appendChild(statusSel);

                return baris;
            };

            const render = (scores, kataKunci = '') => {
                body.replaceChildren();

                if (!scores.length) {
                    const baris = document.createElement('tr');
                    const sel = document.createElement('td');
                    sel.colSpan = 6;
                    sel.style.cssText = 'padding:2.5rem; text-align:center; color:var(--text-muted);';
                    sel.textContent = semuaSkor.length === 0
                        ? 'Belum ada nilai tes yang masuk.'
                        : 'Tidak ada calon siswa yang cocok dengan pencarian "' + kataKunci + '".';
                    baris.appendChild(sel);
                    body.appendChild(baris);

                    return;
                }

                scores.forEach((score) => body.appendChild(buatBaris(score)));
            };

            const normalisasi = (teks) => (teks || '').toString().toLowerCase().trim();

            const terapkanPencarian = () => {
                const kataKunci = normalisasi(searchInput ? searchInput.value : '');
                const hasil = kataKunci === ''
                    ? semuaSkor
                    : semuaSkor.filter((score) =>
                        normalisasi(score.nama_lengkap).includes(kataKunci)
                        || normalisasi(score.nomor_pendaftaran).includes(kataKunci)
                    );

                render(hasil, kataKunci);

                if (searchInfo) {
                    searchInfo.textContent = kataKunci === ''
                        ? ''
                        : 'Ditemukan ' + hasil.length + ' dari ' + semuaSkor.length + ' calon siswa.';
                }
            };

            if (searchInput) {
                searchInput.addEventListener('input', terapkanPencarian);
            }

            const perbarui = async () => {
                try {
                    const response = await fetch(endpoint, {
                        headers: { Accept: 'application/json' },
                    });

                    if (!response.ok) {
                        return;
                    }

                    const data = await response.json();
                    sudahDiumumkan = data.sudah_diumumkan ?? sudahDiumumkan;
                    semuaSkor = data.scores || [];
                    terapkanPencarian();

                    if (updated && data.updated_at) {
                        updated.textContent = 'Terakhir: ' + tanggalFormatter.format(new Date(data.updated_at)) + ' WIB';
                    }
                } catch (error) {
                    // Data terakhir tetap ditampilkan saat koneksi bermasalah.
                }
            };

            window.setInterval(() => {
                if (document.visibilityState === 'visible') {
                    perbarui();
                }
            }, 30000);

            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'visible') {
                    perbarui();
                }
            });
        })();
    </script>
@endpush
