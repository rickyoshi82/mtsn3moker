<x-app-layout>
    <x-slot name="title">Manajemen Pengguna</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Manajemen Pengguna</h1>
            <p class="page-subtitle">Kelola seluruh akun pengguna sistem, role, dan status aksesnya.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem;">

        {{-- Ringkasan --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="stat-card">
                <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Total Pengguna</p>
                <p style="font-size:2rem; font-weight:700; color:var(--text-strong); margin-top:0.25rem; line-height:1;">{{ number_format($summary['total']) }}</p>
            </div>
            <div class="stat-card">
                <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Aktif</p>
                <p style="font-size:2rem; font-weight:700; color:var(--success-fg); margin-top:0.25rem; line-height:1;">{{ number_format($summary['aktif']) }}</p>
            </div>
            <div class="stat-card">
                <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Nonaktif</p>
                <p style="font-size:2rem; font-weight:700; color:var(--text-muted); margin-top:0.25rem; line-height:1;">{{ number_format($summary['nonaktif']) }}</p>
            </div>
        </div>

        {{-- Filter & Aksi --}}
        <div class="card">
            <div class="card-body" style="display:flex; justify-content:space-between; align-items:flex-end; gap:1rem; flex-wrap:wrap;">
                <form id="users-filter-form" method="GET" action="{{ route('admin.users.index') }}" style="display:flex; align-items:flex-end; gap:0.75rem; flex-wrap:wrap;">
                    <div>
                        <label for="role" class="form-label">Role</label>
                        <select id="role" name="role" class="form-input" style="min-width:11rem;">
                            <option value="">Semua Role</option>
                            @foreach($roles as $value => $label)
                                <option value="{{ $value }}" @selected(request('role') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-input" style="min-width:9rem;">
                            <option value="">Semua Status</option>
                            <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                            <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
                        </select>
                    </div>
                    <div style="display:flex; gap:0.5rem;">
                        <button type="submit" class="btn btn-secondary">Terapkan</button>
                        @if(request()->filled('role') || request()->filled('status'))
                            <button type="button" id="users-filter-reset" class="btn btn-secondary">Reset</button>
                        @endif
                    </div>
                </form>

                <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                    <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Tambah Pengguna
                </a>
            </div>
        </div>

        {{-- Tabel (server-side DataTables) --}}
        <div class="card">
            <div style="overflow-x:auto;">
                <table id="users-table" class="data-table" data-url="{{ route('admin.users.datatable') }}">
                    <thead>
                        <tr>
                            <th>Pengguna &amp; Profil</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Terdaftar</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        @vite('resources/js/users-table.js')
    @endpush
</x-app-layout>
