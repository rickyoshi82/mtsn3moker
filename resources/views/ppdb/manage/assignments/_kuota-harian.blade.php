@php
    $hariTerpilih = $kuotaHarian->first(
        fn (array $hari): bool => $hari['tanggal']->isSameDay($tanggalTerpilih)
    );
    $alternatif = $kuotaHarian
        ->reject(fn (array $hari): bool => $hari['penuh'])
        ->take(3);
    $mulaiDefault = $tanggalTerpilih->isToday()
        ? now()
        : $tanggalTerpilih->copy()->setTime(9, 0);
    $selesaiDefault = $mulaiDefault->copy()->addHour();
@endphp

<div style="display:flex; flex-direction:column; gap:0.75rem;">
    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:0.75rem; flex-wrap:wrap;">
        <div>
            <h3 style="font-size:0.875rem; font-weight:700; color:var(--text-strong);">Kuota Harian Tes</h3>
            <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">
                Maksimal {{ $maksPerHari }} calon siswa per hari. Panitia bebas memilih tanggal mana pun; sistem menolak jika kuota hari itu sudah penuh.
            </p>
        </div>
        <span class="badge" style="background:var(--success-bg); color:var(--success-fg); white-space:nowrap;">
            Dipilih: {{ $tanggalTerpilih->translatedFormat('d M Y') }}
        </span>
    </div>

    <form method="GET" action="{{ route($rutePilih, $parameterPilih) }}"
          style="display:flex; align-items:flex-end; gap:0.5rem; flex-wrap:wrap; padding:0.75rem; border:1px dashed var(--success-border); border-radius:0.625rem; background:var(--surface-card);">
        <div>
            <label for="tanggal-tes-pilih" class="form-label">Pilih Tanggal Tes</label>
            <input id="tanggal-tes-pilih" name="tanggal" type="date" class="form-input"
                   value="{{ $tanggalTerpilih->toDateString() }}" style="min-width:12rem;">
        </div>
        <button type="submit" class="btn btn-primary" style="padding:0.55rem 1rem; font-size:0.8125rem;">Tampilkan Kuota</button>
        @if(! $tanggalTerpilih->isToday())
            <a href="{{ route($rutePilih, array_merge($parameterPilih, ['tanggal' => now()->toDateString()])) }}"
               class="btn btn-secondary" style="padding:0.55rem 1rem; font-size:0.8125rem;">Hari Ini</a>
        @endif
        <span style="font-size:0.75rem; color:var(--text-muted);">
            Tanggal dapat dipilih bebas, termasuk di luar daftar {{ \App\Services\PpdbScheduleService::HARI_RINGKASAN }} hari di bawah.
        </span>
    </form>

    @if($hariTerpilih && $hariTerpilih['penuh'])
        <div class="alert alert-warning">
            <span>
                Tanggal {{ $tanggalTerpilih->translatedFormat('d F Y') }} sudah penuh ({{ $maksPerHari }}/{{ $maksPerHari }} calon siswa).
                @if($alternatif->isNotEmpty())
                    Pilih tanggal lain yang masih kosong:
                    @foreach($alternatif as $hari)
                        <a href="{{ route($rutePilih, array_merge($parameterPilih, ['tanggal' => $hari['tanggal']->toDateString()])) }}"
                           style="font-weight:700; color:var(--color-primary-700);">{{ $hari['tanggal']->translatedFormat('d M') }}</a>{{ $loop->last ? '.' : ',' }}
                    @endforeach
                @else
                    Tidak ada tanggal kosong dalam {{ \App\Services\PpdbScheduleService::HARI_RINGKASAN }} hari berikutnya. Silakan pilih tanggal lain melalui kolom tanggal di atas.
                @endif
            </span>
        </div>
    @endif

    <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(10.5rem, 1fr)); gap:0.5rem;">
        @foreach($kuotaHarian as $hari)
            @php
                $terpilih = $tanggalTerpilih->isSameDay($hari['tanggal']);
            @endphp
            <div style="border:1px solid {{ $terpilih ? 'var(--color-primary-500)' : ($hari['penuh'] ? 'var(--danger-border)' : 'var(--border-default)') }}; border-radius:0.625rem; padding:0.75rem; background:{{ $hari['penuh'] ? 'var(--danger-bg)' : ($terpilih ? 'var(--primary-soft-bg)' : 'var(--surface-card)') }};">
                <div style="display:flex; justify-content:space-between; align-items:center; gap:0.5rem;">
                    <strong style="font-size:0.875rem; color:var(--text-strong);">{{ $hari['tanggal']->translatedFormat('d M') }}</strong>
                    <span style="font-size:0.6875rem; font-weight:700; border-radius:999px; padding:0.15rem 0.45rem; background:{{ $hari['penuh'] ? 'var(--danger-bg)' : 'var(--success-bg)' }}; color:{{ $hari['penuh'] ? 'var(--danger-fg)' : 'var(--success-fg)' }};">
                        {{ $hari['penuh'] ? 'Penuh' : 'Sisa '.$hari['sisa'] }}
                    </span>
                </div>
                <p style="font-size:0.6875rem; color:var(--text-muted); margin-top:0.125rem;">{{ $hari['tanggal']->translatedFormat('D, d M Y') }}</p>
                <p style="font-size:0.75rem; color:var(--text-secondary); margin-top:0.375rem;">{{ $hari['terpakai'] }}/{{ $maksPerHari }} calon siswa</p>

                @if($hari['penuh'])
                    <span class="btn btn-secondary" style="display:block; text-align:center; margin-top:0.5rem; padding:0.35rem 0.65rem; font-size:0.75rem; opacity:0.55; cursor:not-allowed;">Penuh</span>
                @else
                    <a href="{{ route($rutePilih, array_merge($parameterPilih, ['tanggal' => $hari['tanggal']->toDateString()])) }}"
                       class="btn btn-secondary"
                       style="display:block; text-align:center; margin-top:0.5rem; padding:0.35rem 0.65rem; font-size:0.75rem;">
                        Pilih Tanggal
                    </a>
                @endif
            </div>
        @endforeach
    </div>

    <div class="alert alert-info" data-persistent>
        <span>Form di bawah terisi otomatis untuk tanggal {{ $tanggalTerpilih->translatedFormat('d F Y') }} pukul {{ $mulaiDefault->format('H:i') }}–{{ $selesaiDefault->format('H:i') }}. Sesuaikan jam bila perlu.</span>
    </div>
</div>
