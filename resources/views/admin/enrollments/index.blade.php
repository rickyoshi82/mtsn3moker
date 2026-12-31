<x-app-layout>
    <x-slot name="title">Penempatan Siswa</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Penempatan Siswa</h1>
            <p class="page-subtitle">Tempatkan siswa aktif ke kelas pada tahun ajaran tertentu.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem;">

        <div class="card">
            <div class="card-body" style="display:flex; justify-content:space-between; align-items:flex-end; gap:1rem; flex-wrap:wrap;">
                <form method="GET" action="{{ route('admin.enrollments.index') }}" style="display:flex; align-items:flex-end; gap:0.75rem; flex-wrap:wrap;">
                    <div>
                        <label for="q" class="form-label">Cari Siswa</label>
                        <input id="q" name="q" type="search" class="form-input" style="min-width:13rem;" value="{{ request('q') }}" placeholder="Nama atau NIS">
                    </div>
                    <div>
                        <label for="academic_year_id" class="form-label">Tahun Ajaran</label>
                        <select id="academic_year_id" name="academic_year_id" class="form-input" style="min-width:12rem;">
                            <option value="">Semua Tahun</option>
                            @foreach($academicYears as $year)
                                <option value="{{ $year->id }}" @selected((string) request('academic_year_id') === (string) $year->id)>{{ $year->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="classroom_id" class="form-label">Kelas</label>
                        <select id="classroom_id" name="classroom_id" class="form-input" style="min-width:10rem;">
                            <option value="">Semua Kelas</option>
                            @foreach($classrooms as $classroom)
                                <option value="{{ $classroom->id }}" @selected((string) request('classroom_id') === (string) $classroom->id)>
                                    {{ $classroom->academicYear?->nama }} — {{ $classroom->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-input" style="min-width:10rem;">
                            <option value="aktif" @selected(request('status', 'aktif') === 'aktif')>Aktif</option>
                            <option value="pindah_kelas" @selected(request('status') === 'pindah_kelas')>Pindah Kelas</option>
                            <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
                            <option value="" @selected(request('status') === '')>Semua Status</option>
                        </select>
                    </div>
                    <div style="display:flex; gap:0.5rem;">
                        <button type="submit" class="btn btn-secondary">Terapkan</button>
                        @if(request()->filled('q') || request()->filled('academic_year_id') || request()->filled('classroom_id') || request()->has('status'))
                            <a href="{{ route('admin.enrollments.index') }}" class="btn btn-secondary">Reset</a>
                        @endif
                    </div>
                </form>

                <a href="{{ route('admin.enrollments.create') }}" class="btn btn-primary">
                    <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Tempatkan Siswa
                </a>
            </div>
        </div>

        <div class="card">
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Tahun Ajaran</th>
                            <th>Status</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($enrollments as $enrollment)
                            <tr>
                                <td style="white-space:nowrap;">{{ $enrollment->student?->nis ?? '-' }}</td>
                                <td style="font-weight:600; color:var(--text-strong);">{{ $enrollment->student?->nama_lengkap ?? '-' }}</td>
                                <td style="font-weight:600;">{{ $enrollment->classroom?->nama ?? '-' }}</td>
                                <td>{{ $enrollment->classroom?->academicYear?->nama ?? '-' }}</td>
                                <td>
                                    @if($enrollment->status === 'aktif')
                                        <span class="badge" style="background:var(--success-bg); color:var(--success-fg);">Aktif</span>
                                    @elseif($enrollment->status === 'pindah_kelas')
                                        <span class="badge" style="background:var(--warning-bg); color:var(--warning-fg);">Pindah Kelas</span>
                                    @else
                                        <span class="badge" style="background:var(--surface-muted); color:var(--text-muted);">Selesai</span>
                                    @endif
                                </td>
                                <td style="text-align:right; white-space:nowrap;">
                                    <form method="POST" action="{{ route('admin.enrollments.destroy', $enrollment) }}" style="display:inline;" onsubmit="return confirm('Hapus penempatan {{ addslashes($enrollment->student?->nama_lengkap ?? 'siswa') }} dari kelas {{ addslashes($enrollment->classroom?->nama ?? '-') }}?');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-danger" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding:2.5rem; text-align:center; color:var(--text-muted);">
                                    Belum ada penempatan siswa. Klik <strong>Tempatkan Siswa</strong> untuk memulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($enrollments->hasPages())
                <div style="padding:1rem 1.5rem; border-top:1px solid var(--border-subtle);">
                    {{ $enrollments->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
