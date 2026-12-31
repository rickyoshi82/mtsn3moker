<x-app-layout>
    <x-slot name="title">Jadwal Tes PPDB</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Jadwal Tes PPDB</h1>
            <p class="page-subtitle">Tetapkan jadwal tes akademik untuk calon siswa yang sudah terverifikasi.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem;">

        @include('ppdb.manage._nav')

        <div class="card" style="overflow:visible;">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Tambah Jadwal Tes</h2>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Hanya pendaftar terverifikasi dan paket tes terbit yang dapat dijadwalkan.</p>
                </div>
            </div>
            <div class="card-body">
                <div style="margin-bottom:1rem;">
                    @include('ppdb.manage.assignments._kuota-harian', [
                        'rutePilih' => 'ppdb.manage.assignments.index',
                        'parameterPilih' => [],
                    ])
                </div>

                @if($registrations->isEmpty() || $exams->isEmpty())
                    <div class="alert alert-warning">
                        <span>
                            @if($registrations->isEmpty())
                                Belum ada pendaftar terverifikasi.
                            @endif
                            @if($exams->isEmpty())
                                Belum ada paket tes terbit.
                            @endif
                            Pastikan keduanya tersedia sebelum menambah jadwal.
                        </span>
                    </div>
                @else
                    @php
                        $mulaiDefault = $tanggalTerpilih->isToday()
                            ? now()
                            : $tanggalTerpilih->copy()->setTime(9, 0);
                        $selesaiDefault = $mulaiDefault->copy()->addHour();
                    @endphp

                    @php
                        $idTerpilihAwal = collect((array) old('ppdb_registration_ids', old('ppdb_registration_id') ? [old('ppdb_registration_id')] : []))
                            ->filter(fn ($id): bool => is_numeric($id))
                            ->map(fn ($id): int => (int) $id)
                            ->unique()
                            ->values()
                            ->all();
                    @endphp

                    <form
                        method="POST"
                        action="{{ route('ppdb.manage.assignments.store') }}"
                        style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:0.75rem; align-items:end;"
                        x-data="{
                            buka: false,
                            terpilih: @js($idTerpilihAwal),
                            examTerpilih: @js((string) old('ppdb_exam_id', '')),
                            terjadwalPerPaket: @js($terjadwalPerPaket),
                            semuaId: @js($registrations->pluck('id')->map(fn ($id): int => (int) $id)->values()->all()),
                            sudahDijadwalkan(id) {
                                const terjadwal = this.terjadwalPerPaket[this.examTerpilih] || [];
                                return terjadwal.map(Number).includes(Number(id));
                            },
                            get tersediaId() {
                                return this.semuaId.filter((id) => ! this.sudahDijadwalkan(id));
                            },
                            get semuaTerpilih() {
                                return this.tersediaId.length > 0 && this.tersediaId.every((id) => this.terpilih.map(Number).includes(Number(id)));
                            },
                            get sebagianTerpilih() {
                                const dipilihTersedia = this.terpilih.map(Number).filter((id) => this.tersediaId.includes(id));
                                return dipilihTersedia.length > 0 && ! this.semuaTerpilih;
                            },
                            pilihSemua(centang) {
                                if (centang) {
                                    this.terpilih = Array.from(new Set([...this.terpilih, ...this.tersediaId].map(Number)));
                                } else {
                                    this.terpilih = [];
                                }
                            },
                            sinkronkanPilihan() {
                                this.terpilih = this.terpilih
                                    .map(Number)
                                    .filter((id) => ! this.sudahDijadwalkan(id));
                            },
                        }"
                        x-init="$watch('examTerpilih', () => sinkronkanPilihan()); sinkronkanPilihan();"
                    >
                        @csrf
                        <div style="grid-column:1 / -1;">
                            <p style="font-size:0.75rem; color:var(--text-muted);">Tanggal tes dapat dipilih bebas. Jika tanggal tujuan sudah penuh, pilih tanggal lain yang masih memiliki sisa kuota.</p>
                        </div>
                        <div>
                            <label for="ppdb_exam_id" class="form-label">Paket Tes</label>
                            <select id="ppdb_exam_id" name="ppdb_exam_id" class="form-input" x-model="examTerpilih" required>
                                <option value="">— Pilih Paket —</option>
                                @foreach($exams as $exam)
                                    <option value="{{ $exam->id }}" @selected((string) old('ppdb_exam_id') === (string) $exam->id)>
                                        {{ $exam->nama }} ({{ $exam->questions_count }} soal)
                                    </option>
                                @endforeach
                            </select>
                            @error('ppdb_exam_id')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                        </div>
                        <div
                            @click.outside="buka = false"
                            @keydown.escape.window="buka = false"
                            style="position:relative;"
                        >
                            <label for="pemicu-calon-siswa" class="form-label">Calon Siswa</label>
                            <button
                                type="button"
                                id="pemicu-calon-siswa"
                                class="form-input form-dropdown-trigger"
                                @click="buka = ! buka"
                                :aria-expanded="buka.toString()"
                                aria-haspopup="true"
                            >
                                <span x-text="terpilih.length === 0 ? '— Pilih Pendaftar —' : terpilih.length + ' calon siswa dipilih'">— Pilih Pendaftar —</span>
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>

                            <div
                                x-show="buka"
                                x-cloak
                                style="position:absolute; z-index:30; top:100%; left:0; right:0; margin-top:0.375rem; background:var(--surface-card); border:1px solid var(--border-default); border-radius:0.75rem; box-shadow:0 12px 30px var(--shadow-color); overflow:hidden;"
                            >
                                <label style="display:flex; align-items:center; gap:0.5rem; padding:0.625rem 0.875rem; border-bottom:1px solid var(--border-subtle); background:var(--surface-card); font-size:0.8125rem; font-weight:700; color:var(--text-strong); cursor:pointer;">
                                    <input
                                        type="checkbox"
                                        x-ref="pilihSemua"
                                        style="width:1rem; height:1rem; accent-color:var(--info-fg);"
                                        :checked="semuaTerpilih"
                                        :disabled="tersediaId.length === 0"
                                        x-effect="$refs.pilihSemua.indeterminate = sebagianTerpilih"
                                        @change="pilihSemua($event.target.checked)"
                                    >
                                    <span x-text="'Pilih Semua (' + tersediaId.length + ')'">Pilih Semua ({{ $registrations->count() }})</span>
                                </label>
                                <div style="max-height:15rem; overflow-y:auto; padding:0.375rem;">
                                    @foreach($registrations as $registration)
                                        <label
                                            style="display:flex; align-items:flex-start; gap:0.5rem; padding:0.5rem 0.625rem; border-radius:0.5rem; font-size:0.8125rem; color:var(--text-body); cursor:pointer;"
                                            x-bind:style="{ opacity: sudahDijadwalkan({{ $registration->id }}) ? 0.55 : 1, cursor: sudahDijadwalkan({{ $registration->id }}) ? 'not-allowed' : 'pointer' }"
                                        >
                                            <input
                                                type="checkbox"
                                                name="ppdb_registration_ids[]"
                                                value="{{ $registration->id }}"
                                                x-model.number="terpilih"
                                                :disabled="sudahDijadwalkan({{ $registration->id }})"
                                                style="width:1rem; height:1rem; margin-top:0.125rem; flex-shrink:0; accent-color:var(--info-fg);"
                                            >
                                            <span>
                                                <strong style="font-weight:600;">{{ $registration->nomor_pendaftaran }}</strong><br>
                                                {{ $registration->nama_lengkap }}
                                                <span
                                                    x-show="sudahDijadwalkan({{ $registration->id }})"
                                                    x-cloak
                                                    style="display:block; margin-top:0.125rem; font-size:0.7rem; font-weight:700; color:var(--danger-fg);"
                                                >Sudah dijadwalkan pada paket ini</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            @error('ppdb_registration_ids')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            @error('ppdb_registration_ids.*')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            @error('ppdb_registration_id')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="dijadwalkan_mulai" class="form-label">Tanggal &amp; Jam Mulai</label>
                            <input id="dijadwalkan_mulai" name="dijadwalkan_mulai" type="datetime-local" class="form-input" value="{{ old('dijadwalkan_mulai', $mulaiDefault->format('Y-m-d\TH:i')) }}" required>
                            @error('dijadwalkan_mulai')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="dijadwalkan_selesai" class="form-label">Tanggal &amp; Jam Selesai</label>
                            <input id="dijadwalkan_selesai" name="dijadwalkan_selesai" type="datetime-local" class="form-input" value="{{ old('dijadwalkan_selesai', $selesaiDefault->format('Y-m-d\TH:i')) }}" required>
                            @error('dijadwalkan_selesai')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary">Tambah Jadwal</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('ppdb.manage.assignments.index') }}" style="display:flex; align-items:flex-end; gap:0.75rem; flex-wrap:wrap;">
                    <div>
                        <label for="q" class="form-label">Cari Calon Siswa</label>
                        <input id="q" name="q" type="search" class="form-input" style="min-width:16rem;" value="{{ request('q') }}" placeholder="Nama atau nomor pendaftaran">
                    </div>
                    <div>
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-input" style="min-width:12rem;">
                            <option value="">Semua Status</option>
                            @foreach($statuses as $value => $label)
                                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="display:flex; gap:0.5rem;">
                        <button type="submit" class="btn btn-secondary">Terapkan</button>
                        @if(request()->filled('q') || request()->filled('status'))
                            <a href="{{ route('ppdb.manage.assignments.index') }}" class="btn btn-secondary">Reset</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nomor Pendaftaran</th>
                            <th>Calon Siswa</th>
                            <th>Paket Tes</th>
                            <th>Jadwal</th>
                            <th>Status</th>
                            <th>Nilai</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignments as $assignment)
                            <tr>
                                <td style="font-weight:700;">{{ $assignment->registration?->nomor_pendaftaran ?? '-' }}</td>
                                <td>{{ $assignment->registration?->nama_lengkap ?? '-' }}</td>
                                <td>
                                    <span style="font-weight:600;">{{ $assignment->exam?->nama ?? 'Tes dihapus' }}</span>
                                    <span style="display:block; font-size:0.75rem; color:var(--text-muted);">{{ $assignment->exam?->durasi_menit ?? 0 }} menit</span>
                                    @if($assignment->token_soal)
                                        <span style="display:block; font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Token soal: <strong style="font-family:monospace; letter-spacing:0.03em;">{{ $assignment->token_soal }}</strong></span>
                                    @endif
                                </td>
                                <td style="font-size:0.8125rem;">
                                    {{ $assignment->dijadwalkan_mulai?->translatedFormat('d M Y, H:i') }}
                                    <span style="display:block; font-size:0.75rem; color:var(--text-muted);">s.d. {{ $assignment->dijadwalkan_selesai?->translatedFormat('d M Y, H:i') }}</span>
                                </td>
                                <td>{{ $assignment->status_label }}</td>
                                <td style="font-weight:700;">{{ $assignment->nilai !== null ? number_format($assignment->nilai, 2, ',', '.') : '—' }}</td>
                                <td style="text-align:right; white-space:nowrap;">
                                    @if($assignment->registration)
                                        <a href="{{ route('ppdb.manage.registrations.show', $assignment->registration) }}" class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Detail</a>
                                    @endif
                                    @if($assignment->status === 'terjadwal')
                                        <form method="POST" action="{{ route('ppdb.manage.assignments.destroy', $assignment) }}" style="display:inline; margin-left:0.375rem;" onsubmit="return confirm('Hapus jadwal tes ini?');">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="btn btn-danger" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Hapus</button>
                                        </form>
                                    @elseif($assignment->status === 'selesai')
                                        <a href="{{ route('ppdb.manage.results.show', $assignment) }}" class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.8125rem; margin-left:0.375rem;">Hasil</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="padding:2.5rem; text-align:center; color:var(--text-muted);">Belum ada jadwal tes.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($assignments->hasPages())
                <div style="padding:1rem 1.5rem; border-top:1px solid var(--border-subtle);">
                    {{ $assignments->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
