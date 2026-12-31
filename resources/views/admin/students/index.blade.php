<x-app-layout>
    <x-slot name="title">Data Siswa</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Data Siswa</h1>
            <p class="page-subtitle">Kelola data induk siswa, status, dan penempatan kelas.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem;">

        {{-- Filter & Aksi --}}
        <div class="card">
            <div class="card-body" style="display:flex; justify-content:space-between; align-items:flex-end; gap:1rem; flex-wrap:wrap;">
                <form method="GET" action="{{ route('admin.students.index') }}" style="display:flex; align-items:flex-end; gap:0.75rem; flex-wrap:wrap;">
                    <div>
                        <label for="q" class="form-label">Cari Siswa</label>
                        <input id="q" name="q" type="search" class="form-input" style="min-width:15rem;" value="{{ request('q') }}" placeholder="Nama, NIS, atau NISN">
                    </div>
                    <div>
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-input" style="min-width:11rem;">
                            <option value="">Semua Status</option>
                            @foreach($statuses as $value => $label)
                                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="display:flex; gap:0.5rem;">
                        <button type="submit" class="btn btn-secondary">Terapkan</button>
                        @if(request()->filled('q') || request()->filled('status'))
                            <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">Reset</a>
                        @endif
                    </div>
                </form>

                <a href="{{ route('admin.students.create') }}" class="btn btn-primary">
                    <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Tambah Siswa
                </a>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="card">
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>NIS / NISN</th>
                            <th>Nama Siswa</th>
                            <th>L/P</th>
                            <th>Kelas Saat Ini</th>
                            <th>Status</th>
                            <th>Akun</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td style="white-space:nowrap;">
                                    <span style="font-weight:600;">{{ $student->nis }}</span>
                                    <span style="display:block; font-size:0.75rem; color:var(--text-muted);">{{ $student->nisn ?: 'NISN -' }}</span>
                                </td>
                                <td>
                                    <span style="font-weight:600; color:var(--text-strong);">{{ $student->nama_lengkap }}</span>
                                    <span style="display:block; font-size:0.75rem; color:var(--text-muted);">{{ $student->user?->email ?? 'Tanpa akun' }}</span>
                                </td>
                                <td>{{ $student->jenis_kelamin }}</td>
                                <td>
                                    @if($student->currentEnrollment?->classroom)
                                        <span style="font-weight:600;">{{ $student->currentEnrollment->classroom->nama }}</span>
                                        <span style="display:block; font-size:0.75rem; color:var(--text-muted);">{{ $student->currentEnrollment->classroom->academicYear?->nama }}</span>
                                    @else
                                        <span class="badge" style="background:var(--surface-muted); color:var(--text-muted);">Belum ditempatkan</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $statusStyle = match($student->status) {
                                            'aktif' => 'background:var(--success-bg); color:var(--success-fg);',
                                            'lulus' => 'background:var(--info-bg); color:var(--info-fg);',
                                            'mutasi_keluar' => 'background:var(--warning-bg); color:var(--warning-fg);',
                                            'drop_out' => 'background:var(--danger-bg); color:var(--danger-fg);',
                                            default => 'background:var(--surface-muted); color:var(--text-muted);',
                                        };
                                    @endphp
                                    <span class="badge" style="{{ $statusStyle }}">{{ $statuses[$student->status] ?? $student->status }}</span>
                                </td>
                                <td>
                                    @if($student->user?->is_active)
                                        <span class="badge" style="background:var(--success-bg); color:var(--success-fg);">Aktif</span>
                                    @else
                                        <span class="badge" style="background:var(--surface-muted); color:var(--text-muted);">Nonaktif</span>
                                    @endif
                                </td>
                                <td style="text-align:right; white-space:nowrap;">
                                    <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Edit</a>
                                    <form method="POST" action="{{ route('admin.students.destroy', $student) }}" style="display:inline;" onsubmit="return confirm('Arsipkan data siswa {{ addslashes($student->nama_lengkap) }}? Akun login akan dinonaktifkan.');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-danger" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Arsipkan</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="padding:2.5rem; text-align:center; color:var(--text-muted);">
                                    Belum ada data siswa. Klik <strong>Tambah Siswa</strong> untuk memulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($students->hasPages())
                <div style="padding:1rem 1.5rem; border-top:1px solid var(--border-subtle);">
                    {{ $students->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
