<x-app-layout>
    <x-slot name="title">Guru &amp; Tendik</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Guru &amp; Tendik</h1>
            <p class="page-subtitle">Kelola data pegawai madrasah dan akun login-nya.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem;">

        <div class="card">
            <div class="card-body" style="display:flex; justify-content:space-between; align-items:flex-end; gap:1rem; flex-wrap:wrap;">
                <form method="GET" action="{{ route('admin.employees.index') }}" style="display:flex; align-items:flex-end; gap:0.75rem; flex-wrap:wrap;">
                    <div>
                        <label for="q" class="form-label">Cari Pegawai</label>
                        <input id="q" name="q" type="search" class="form-input" style="min-width:15rem;" value="{{ request('q') }}" placeholder="Nama atau NIP">
                    </div>
                    <div>
                        <label for="jenis" class="form-label">Jenis Pegawai</label>
                        <select id="jenis" name="jenis" class="form-input" style="min-width:11rem;">
                            <option value="">Semua</option>
                            @foreach($jenisOptions as $value => $label)
                                <option value="{{ $value }}" @selected(request('jenis') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="display:flex; gap:0.5rem;">
                        <button type="submit" class="btn btn-secondary">Terapkan</button>
                        @if(request()->filled('q') || request()->filled('jenis'))
                            <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">Reset</a>
                        @endif
                    </div>
                </form>

                <div style="display:flex; gap:0.5rem;">
                    <a href="{{ route('admin.employees.archived') }}" class="btn btn-secondary">
                        <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Data Diarsipkan
                    </a>
                    <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">
                        <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Tambah Pegawai
                    </a>
                </div>
            </div>
        </div>

        <div class="card">
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>NIP</th>
                            <th>Nama Pegawai</th>
                            <th>Jenis</th>
                            <th>Jabatan</th>
                            <th>Status</th>
                            <th>Wali Kelas</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $employee)
                            <tr>
                                <td style="white-space:nowrap;">{{ $employee->nip ?: '-' }}</td>
                                <td>
                                    <span style="font-weight:600; color:var(--text-strong);">{{ $employee->nama_gelar }}</span>
                                    <span style="display:block; font-size:0.75rem; color:var(--text-muted);">{{ $employee->user?->email ?? 'Tanpa akun' }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-role-{{ $employee->jenis_pegawai }}">{{ $jenisOptions[$employee->jenis_pegawai] ?? $employee->jenis_pegawai }}</span>
                                </td>
                                <td>{{ $employee->jabatan ?: '-' }}</td>
                                <td>
                                    <span class="badge" style="background:var(--surface-muted); color:var(--text-muted);">{{ $statusKepegawaian[$employee->status_kepegawaian] ?? $employee->status_kepegawaian }}</span>
                                </td>
                                <td>
                                    @if($employee->classrooms_as_wali_count > 0)
                                        <span class="badge" style="background:var(--info-bg); color:var(--info-fg);">{{ $employee->classrooms_as_wali_count }} kelas</span>
                                    @else
                                        <span style="font-size:0.8125rem; color:var(--text-muted);">-</span>
                                    @endif
                                </td>
                                <td style="text-align:right; white-space:nowrap;">
                                    @if($employee->is_active)
                                        <span class="badge" style="background:var(--success-bg); color:var(--success-fg);">Aktif</span>
                                    @else
                                        <span class="badge" style="background:var(--surface-muted); color:var(--text-muted);">Nonaktif</span>
                                    @endif
                                    <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.8125rem; margin-left:0.375rem;">Edit</a>
                                    <form method="POST" action="{{ route('admin.employees.destroy', $employee) }}" style="display:inline;" onsubmit="return confirm('Arsipkan data pegawai {{ addslashes($employee->nama_gelar) }}? Akun login akan dinonaktifkan.');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-danger" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Arsipkan</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="padding:2.5rem; text-align:center; color:var(--text-muted);">
                                    Belum ada data pegawai. Klik <strong>Tambah Pegawai</strong> untuk memulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($employees->hasPages())
                <div style="padding:1rem 1.5rem; border-top:1px solid var(--border-subtle);">
                    {{ $employees->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
