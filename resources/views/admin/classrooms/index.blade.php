<x-app-layout>
    <x-slot name="title">Kelas &amp; Rombel</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Kelas &amp; Rombel</h1>
            <p class="page-subtitle">Kelola rombongan belajar, wali kelas, dan kapasitas.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem;">

        <div class="card">
            <div class="card-body" style="display:flex; justify-content:space-between; align-items:flex-end; gap:1rem; flex-wrap:wrap;">
                <form method="GET" action="{{ route('admin.classrooms.index') }}" style="display:flex; align-items:flex-end; gap:0.75rem; flex-wrap:wrap;">
                    <div>
                        <label for="q" class="form-label">Cari Kelas</label>
                        <input id="q" name="q" type="search" class="form-input" style="min-width:11rem;" value="{{ request('q') }}" placeholder="Contoh: 7-A">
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
                        <label for="tingkat" class="form-label">Tingkat</label>
                        <select id="tingkat" name="tingkat" class="form-input" style="min-width:8rem;">
                            <option value="">Semua</option>
                            <option value="7" @selected(request('tingkat') === '7')>7</option>
                            <option value="8" @selected(request('tingkat') === '8')>8</option>
                            <option value="9" @selected(request('tingkat') === '9')>9</option>
                        </select>
                    </div>
                    <div style="display:flex; gap:0.5rem;">
                        <button type="submit" class="btn btn-secondary">Terapkan</button>
                        @if(request()->filled('q') || request()->filled('academic_year_id') || request()->filled('tingkat'))
                            <a href="{{ route('admin.classrooms.index') }}" class="btn btn-secondary">Reset</a>
                        @endif
                    </div>
                </form>

                <a href="{{ route('admin.classrooms.create') }}" class="btn btn-primary">
                    <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Tambah Kelas
                </a>
            </div>
        </div>

        <div class="card">
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kelas</th>
                            <th>Tahun Ajaran</th>
                            <th>Tingkat</th>
                            <th>Wali Kelas</th>
                            <th>Terisi / Kapasitas</th>
                            <th>Status</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($classrooms as $classroom)
                            <tr>
                                <td style="font-weight:700; color:var(--text-strong);">{{ $classroom->nama }}</td>
                                <td>{{ $classroom->academicYear?->nama ?? '-' }}</td>
                                <td>{{ $classroom->tingkat }}</td>
                                <td>{{ $classroom->waliKelas?->nama_gelar ?? '-' }}</td>
                                <td>
                                    <div style="display:flex; align-items:center; gap:0.5rem;">
                                        <div style="flex:1; min-width:5rem; height:0.375rem; background:var(--surface-muted); border-radius:9999px; overflow:hidden;">
                                            @php
                                                $persen = $classroom->kapasitas > 0 ? min(100, round(($classroom->active_enrollments_count / $classroom->kapasitas) * 100)) : 0;
                                            @endphp
                                            <div style="width:{{ $persen }}%; height:100%; background:{{ $persen >= 100 ? 'oklch(0.55 0.20 25)' : 'var(--color-primary-600)' }};"></div>
                                        </div>
                                        <span style="font-size:0.8125rem; white-space:nowrap;">{{ $classroom->active_enrollments_count }} / {{ $classroom->kapasitas }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if($classroom->is_active)
                                        <span class="badge" style="background:var(--success-bg); color:var(--success-fg);">Aktif</span>
                                    @else
                                        <span class="badge" style="background:var(--surface-muted); color:var(--text-muted);">Nonaktif</span>
                                    @endif
                                </td>
                                <td style="text-align:right; white-space:nowrap;">
                                    <a href="{{ route('admin.classrooms.edit', $classroom) }}" class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Edit</a>
                                    <form method="POST" action="{{ route('admin.classrooms.destroy', $classroom) }}" style="display:inline;" onsubmit="return confirm('Hapus kelas {{ addslashes($classroom->nama) }}?');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-danger" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="padding:2.5rem; text-align:center; color:var(--text-muted);">
                                    Belum ada kelas. Klik <strong>Tambah Kelas</strong> untuk memulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($classrooms->hasPages())
                <div style="padding:1rem 1.5rem; border-top:1px solid var(--border-subtle);">
                    {{ $classrooms->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
