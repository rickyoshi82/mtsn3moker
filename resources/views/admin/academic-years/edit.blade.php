<x-app-layout>
    <x-slot name="title">Edit Tahun Ajaran</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Edit Tahun Ajaran</h1>
            <p class="page-subtitle">Perbarui periode dan kelola semester {{ $academicYear->nama }}.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem; max-width:56rem;">
        @include('admin.academic-years._form', [
            'academicYear' => $academicYear,
        ])

        {{-- Semester --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Semester</h2>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Satu tahun ajaran terdiri dari semester Ganjil dan Genap.</p>
                </div>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-error" style="margin-bottom:1rem;">
                        <div>
                            @foreach($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div style="overflow-x:auto; margin-bottom:1rem;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Semester</th>
                                <th>Periode</th>
                                <th>Status</th>
                                <th style="text-align:right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($academicYear->semesters as $semester)
                                <tr>
                                    <td style="font-weight:600;">{{ $semester->nama }}</td>
                                    <td style="white-space:nowrap; font-size:0.8125rem;">
                                        {{ $semester->tanggal_mulai?->translatedFormat('d M Y') }} — {{ $semester->tanggal_akhir?->translatedFormat('d M Y') }}
                                    </td>
                                    <td>
                                        @if($semester->is_active)
                                            <span class="badge" style="background:var(--success-bg); color:var(--success-fg);">Aktif</span>
                                        @else
                                            <span class="badge" style="background:var(--surface-muted); color:var(--text-muted);">Tidak Aktif</span>
                                        @endif
                                    </td>
                                    <td style="text-align:right; white-space:nowrap;">
                                        @if(! $semester->is_active)
                                            <form method="POST" action="{{ route('admin.semesters.activate', $semester) }}" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Aktifkan</button>
                                            </form>
                                        @endif
                                        <details style="display:inline-block; margin-left:0.375rem; vertical-align:middle;">
                                            <summary class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.8125rem; list-style:none; display:inline-flex;">Edit</summary>
                                            <form method="POST" action="{{ route('admin.semesters.update', $semester) }}" style="margin-top:0.5rem; padding:0.75rem; border:1px solid var(--border-default); border-radius:0.5rem; display:flex; gap:0.5rem; flex-wrap:wrap; align-items:flex-end; text-align:left;">
                                                @csrf
                                                @method('patch')
                                                <input type="hidden" name="academic_year_id" value="{{ $academicYear->id }}">
                                                <div>
                                                    <label class="form-label" style="font-size:0.7rem;">Semester</label>
                                                    <select name="nama" class="form-input" style="width:7.5rem;">
                                                        <option value="Ganjil" @selected($semester->nama === 'Ganjil')>Ganjil</option>
                                                        <option value="Genap" @selected($semester->nama === 'Genap')>Genap</option>
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="form-label" style="font-size:0.7rem;">Mulai</label>
                                                    <input type="date" name="tanggal_mulai" class="form-input" value="{{ $semester->tanggal_mulai?->format('Y-m-d') }}" required>
                                                </div>
                                                <div>
                                                    <label class="form-label" style="font-size:0.7rem;">Akhir</label>
                                                    <input type="date" name="tanggal_akhir" class="form-input" value="{{ $semester->tanggal_akhir?->format('Y-m-d') }}" required>
                                                </div>
                                                <label style="display:flex; align-items:center; gap:0.375rem; font-size:0.75rem; font-weight:600;">
                                                    <input type="checkbox" name="is_active" value="1" @checked($semester->is_active)> Aktif
                                                </label>
                                                <button type="submit" class="btn btn-primary" style="padding:0.4rem 0.75rem; font-size:0.8125rem;">Simpan</button>
                                            </form>
                                        </details>
                                        @if(! $semester->is_active)
                                            <form method="POST" action="{{ route('admin.semesters.destroy', $semester) }}" style="display:inline; margin-left:0.375rem;" onsubmit="return confirm('Hapus semester {{ $semester->nama }}?');">
                                                @csrf
                                                @method('delete')
                                                <button type="submit" class="btn btn-danger" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Hapus</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="padding:1.5rem; text-align:center; color:var(--text-muted);">Belum ada semester.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <h3 style="font-size:0.875rem; font-weight:700; color:var(--text-body); margin-bottom:0.75rem;">Tambah Semester</h3>
                <form method="POST" action="{{ route('admin.semesters.store', $academicYear) }}" style="display:flex; gap:0.75rem; flex-wrap:wrap; align-items:flex-end;">
                    @csrf
                    <input type="hidden" name="academic_year_id" value="{{ $academicYear->id }}">
                    <div>
                        <label for="semester_nama" class="form-label">Semester</label>
                        <select id="semester_nama" name="nama" class="form-input" style="width:8rem;" required>
                            <option value="Ganjil" @selected(old('nama') === 'Ganjil')>Ganjil</option>
                            <option value="Genap" @selected(old('nama') === 'Genap')>Genap</option>
                        </select>
                    </div>
                    <div>
                        <label for="semester_mulai" class="form-label">Tanggal Mulai</label>
                        <input id="semester_mulai" name="tanggal_mulai" type="date" class="form-input" value="{{ old('tanggal_mulai') }}" required>
                    </div>
                    <div>
                        <label for="semester_akhir" class="form-label">Tanggal Akhir</label>
                        <input id="semester_akhir" name="tanggal_akhir" type="date" class="form-input" value="{{ old('tanggal_akhir') }}" required>
                    </div>
                    <label style="display:flex; align-items:center; gap:0.375rem; font-size:0.8125rem; font-weight:600; padding-bottom:0.5rem;">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active'))> Aktifkan
                    </label>
                    <button type="submit" class="btn btn-primary" style="margin-bottom:0.0625rem;">Tambah</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
