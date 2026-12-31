<x-app-layout>
    <x-slot name="title">Tahun Ajaran &amp; Semester</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Tahun Ajaran &amp; Semester</h1>
            <p class="page-subtitle">Kelola periode akademik madrasah.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem;">

        <div class="card">
            <div class="card-body" style="display:flex; justify-content:flex-end;">
                <a href="{{ route('admin.academic-years.create') }}" class="btn btn-primary">
                    <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Tambah Tahun Ajaran
                </a>
            </div>
        </div>

        <div class="card">
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tahun Ajaran</th>
                            <th>Periode</th>
                            <th>Semester</th>
                            <th>Kelas</th>
                            <th>Penempatan</th>
                            <th>Status</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($academicYears as $year)
                            <tr>
                                <td style="font-weight:700; color:var(--text-strong);">{{ $year->nama }}</td>
                                <td style="white-space:nowrap; font-size:0.8125rem;">
                                    {{ $year->tanggal_mulai?->translatedFormat('d M Y') }} — {{ $year->tanggal_akhir?->translatedFormat('d M Y') }}
                                </td>
                                <td>{{ $year->semesters_count }}</td>
                                <td>{{ $year->classrooms_count }}</td>
                                <td>{{ $year->enrollments_count }}</td>
                                <td>
                                    @if($year->is_active)
                                        <span class="badge" style="background:var(--success-bg); color:var(--success-fg);">Aktif</span>
                                    @else
                                        <span class="badge" style="background:var(--surface-muted); color:var(--text-muted);">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td style="text-align:right; white-space:nowrap;">
                                    @if(! $year->is_active)
                                        <form method="POST" action="{{ route('admin.academic-years.activate', $year) }}" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Aktifkan</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('admin.academic-years.edit', $year) }}" class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.8125rem; margin-left:0.375rem;">Edit</a>
                                    @if(! $year->is_active)
                                        <form method="POST" action="{{ route('admin.academic-years.destroy', $year) }}" style="display:inline; margin-left:0.375rem;" onsubmit="return confirm('Hapus tahun ajaran {{ addslashes($year->nama) }}?');">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="btn btn-danger" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="padding:2.5rem; text-align:center; color:var(--text-muted);">
                                    Belum ada tahun ajaran. Klik <strong>Tambah Tahun Ajaran</strong> untuk memulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
