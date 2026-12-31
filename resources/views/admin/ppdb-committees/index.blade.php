<x-app-layout>
    <x-slot name="title">Panitia PPDB</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Panitia PPDB</h1>
            <p class="page-subtitle">Tunjuk guru sebagai panitia yang berwenang mengelola soal, verifikasi, dan jadwal tes.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem;">

        <div class="card">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Tunjuk Panitia Baru</h2>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Hanya akun dengan role Guru yang dapat ditunjuk sebagai panitia PPDB.</p>
                </div>
            </div>
            <div class="card-body">
                @if($guru->isEmpty())
                    <div class="alert alert-info"><span>Tidak ada akun guru aktif yang belum menjadi panitia.</span></div>
                @else
                    <form method="POST" action="{{ route('admin.ppdb-committees.store') }}" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:0.75rem; align-items:end;">
                        @csrf
                        <div>
                            <label for="user_id" class="form-label">Guru</label>
                            <select id="user_id" name="user_id" class="form-input" required>
                                <option value="">— Pilih Guru —</option>
                                @foreach($guru as $user)
                                    <option value="{{ $user->id }}" @selected((string) old('user_id') === (string) $user->id)>
                                        {{ $user->name }}{{ $user->employeeProfile?->nip ? ' — NIP '.$user->employeeProfile->nip : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="jabatan" class="form-label">Jabatan dalam Panitia</label>
                            <input id="jabatan" name="jabatan" type="text" class="form-input" value="{{ old('jabatan') }}" placeholder="Contoh: Ketua / Sekretaris / Anggota">
                            @error('jabatan')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary">Tunjuk Panitia</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Daftar Panitia Aktif</h2>
            </div>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama Guru</th>
                            <th>NIP</th>
                            <th>Jabatan</th>
                            <th>Status</th>
                            <th>Ditunjuk</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($committees as $committee)
                            <tr>
                                <td>
                                    <span style="font-weight:600; color:var(--text-strong);">{{ $committee->user?->name ?? '-' }}</span>
                                    <span style="display:block; font-size:0.75rem; color:var(--text-muted);">{{ $committee->user?->email }}</span>
                                </td>
                                <td>{{ $committee->user?->employeeProfile?->nip ?? '-' }}</td>
                                <td>{{ $committee->jabatan }}</td>
                                <td>
                                    @if($committee->is_active)
                                        <span class="badge" style="background:var(--success-bg); color:var(--success-fg);">Aktif</span>
                                    @else
                                        <span class="badge" style="background:var(--surface-muted); color:var(--text-muted);">Nonaktif</span>
                                    @endif
                                </td>
                                <td style="font-size:0.8125rem;">{{ $committee->created_at?->translatedFormat('d M Y') ?? '-' }}</td>
                                <td style="text-align:right;">
                                    <form method="POST" action="{{ route('admin.ppdb-committees.destroy', $committee) }}" onsubmit="return confirm('Cabut penunjukan {{ addslashes($committee->user?->name) }} sebagai panitia PPDB?');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-danger" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Cabut</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding:2.5rem; text-align:center; color:var(--text-muted);">Belum ada guru yang ditunjuk sebagai panitia PPDB.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-body" style="display:flex; align-items:flex-start; gap:0.75rem;">
                <span style="font-size:1.25rem;">ℹ️</span>
                <div style="font-size:0.8125rem; line-height:1.7; color:var(--text-muted);">
                    <p style="font-weight:700; color:var(--text-body);">Hak akses panitia</p>
                    <p>Panitia dapat membuka menu <strong>PPDB</strong> pada sidebar untuk memverifikasi pendaftar, membuat paket tes dan soal, mengatur jadwal, serta melihat hasil tes. Admin tetap memiliki akses penuh tanpa perlu ditunjuk.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
