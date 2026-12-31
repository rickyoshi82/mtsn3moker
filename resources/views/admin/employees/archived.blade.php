<x-app-layout>
    <x-slot name="title">Guru &amp; Tendik Diarsipkan</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Guru &amp; Tendik Diarsipkan</h1>
            <p class="page-subtitle">Kelola data pegawai yang telah diarsipkan.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem;">

        <div class="card">
            <div class="card-body" style="display:flex; justify-content:space-between; align-items:flex-end; gap:1rem; flex-wrap:wrap;">
                <form method="GET" action="{{ route('admin.employees.archived') }}" style="display:flex; align-items:flex-end; gap:0.75rem; flex-wrap:wrap;">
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
                            <a href="{{ route('admin.employees.archived') }}" class="btn btn-secondary">Reset</a>
                        @endif
                    </div>
                </form>

                <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">
                    <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Kembali
                </a>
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
                            <th>Tanggal Arsip</th>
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
                                <td style="white-space:nowrap; font-size:0.875rem;">
                                    {{ $employee->deleted_at?->format('d M Y H:i') ?? '-' }}
                                </td>
                                <td style="text-align:right; white-space:nowrap;">
                                    <form method="POST" action="{{ route('admin.employees.restore', $employee->id) }}" style="display:inline;" onsubmit="return confirm('Pulihkan data pegawai {{ addslashes($employee->nama_gelar) }}? Akun login akan diaktifkan kembali.');">
                                        @csrf
                                        <button type="submit" class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Pulihkan</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="padding:2.5rem; text-align:center; color:var(--text-muted);">
                                    Belum ada data pegawai yang diarsipkan.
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
