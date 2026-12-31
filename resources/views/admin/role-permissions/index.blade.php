<x-app-layout>
    <x-slot name="title">Manajemen Hak Akses</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Manajemen Hak Akses</h1>
            <p class="page-subtitle">Atur hak akses fitur untuk setiap role pengguna.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem;">
        @if($errors->any())
            <div class="alert alert-error">
                <div>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Pilih Role --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Pilih Role Pengguna</h2>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Setiap role memiliki daftar hak akses fitur yang dapat diatur secara terpisah.</p>
                </div>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-6 gap-3">
                    @foreach($roles as $roleKey => $roleLabel)
                        @php $isActiveRole = $selectedRole === $roleKey; @endphp
                        <a href="{{ route('admin.role-permissions.index', ['role' => $roleKey]) }}"
                           style="display:flex; flex-direction:column; gap:0.35rem; padding:0.875rem 1rem; border-radius:0.75rem; border:1px solid {{ $isActiveRole ? 'var(--color-primary-500)' : 'var(--border-default)' }}; background:{{ $isActiveRole ? 'var(--primary-soft-bg)' : 'var(--surface-card)' }}; text-decoration:none; transition:all 0.15s ease; min-width:0;">
                            <span style="display:flex; align-items:center; justify-content:space-between; gap:0.5rem; min-width:0;">
                                <span style="font-size:0.875rem; font-weight:700; line-height:1.3; color:{{ $isActiveRole ? 'var(--success-fg)' : 'var(--text-body)' }};">{{ $roleLabel }}</span>
                                <span class="badge badge-role-{{ $roleKey }}" style="flex-shrink:0;">{{ $roleSummaries[$roleKey] ?? 0 }}</span>
                            </span>
                            <span style="font-size:0.7rem; line-height:1.4; color:var(--text-muted);">
                                {{ $roleKey === 'admin' ? 'Akses penuh' : $roleSummaries[$roleKey].' dari '.$totalPermissions.' fitur' }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Checklist Hak Akses --}}
        <form method="POST" action="{{ route('admin.role-permissions.update', $selectedRole) }}" id="role-permission-form">
            @csrf
            @method('put')

            <div class="card">
                <div class="card-header" style="gap:1rem; flex-wrap:wrap;">
                    <div>
                        <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">
                            Checklist Hak Akses — {{ $roles[$selectedRole] }}
                        </h2>
                        <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">
                            @if($selectedRole === 'admin')
                                Role Admin selalu memiliki akses penuh ke seluruh fitur sistem.
                            @else
                                Centang fitur yang diizinkan untuk role ini, lalu klik Simpan Perubahan.
                            @endif
                        </p>
                    </div>

                    @if($selectedRole !== 'admin')
                        <div style="display:flex; align-items:center; gap:0.5rem; flex-wrap:wrap;">
                            <button type="button" id="select-all-permissions" class="btn btn-secondary" style="padding:0.4rem 0.75rem; font-size:0.8125rem;">Centang Semua</button>
                            <button type="button" id="clear-all-permissions" class="btn btn-secondary" style="padding:0.4rem 0.75rem; font-size:0.8125rem;">Hapus Semua</button>
                            <button type="submit" class="btn btn-primary">
                                <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                Simpan Perubahan
                            </button>
                        </div>
                    @endif
                </div>

                <div class="card-body" style="display:flex; flex-direction:column; gap:1rem;">
                    @if($selectedRole === 'admin')
                        <div class="alert alert-info">
                            <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;margin-top:0.0625rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Hak akses Admin tidak dapat dibatasi. Role Admin selalu dapat mengakses seluruh fitur dan halaman manajemen hak akses ini.</span>
                        </div>
                    @else
                        <div class="alert alert-info" style="align-items:center; justify-content:space-between; gap:0.75rem; flex-wrap:wrap;">
                            <span style="line-height:1.5;">Perubahan hak akses akan langsung berlaku pada menu sidebar dan akses halaman pengguna dengan role <strong>{{ $roles[$selectedRole] }}</strong>.</span>
                            <span id="permission-count" class="badge" style="background:var(--success-bg); color:var(--success-fg); white-space:nowrap;">
                                {{ count($activePermissions) }} fitur dipilih
                            </span>
                        </div>
                    @endif

                    @foreach($groups as $groupName => $permissions)
                        @php
                            $applicablePermissions = collect($permissions)->filter(
                                fn (array $meta): bool => $selectedRole === 'admin' || in_array($selectedRole, $meta['roles'], true)
                            );
                        @endphp

                        @if($applicablePermissions->isNotEmpty())
                            <div>
                                <h3 style="font-size:0.8125rem; font-weight:700; letter-spacing:0.04em; text-transform:uppercase; color:var(--text-muted); margin-bottom:0.5rem;">
                                    {{ $groupName }}
                                </h3>
                                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(17rem, 1fr)); gap:0.625rem;">
                                    @foreach($applicablePermissions as $permissionKey => $meta)
                                        @php
                                            $isChecked = $selectedRole === 'admin'
                                                || in_array($permissionKey, old('permissions', $activePermissions), true);
                                        @endphp
                                        <label style="display:flex; align-items:flex-start; gap:0.75rem; padding:0.875rem; border:1px solid {{ $isChecked ? 'var(--primary-soft-border)' : 'var(--border-default)' }}; border-radius:0.75rem; background:{{ $isChecked ? 'var(--primary-soft-bg)' : 'var(--surface-card)' }}; cursor:{{ $selectedRole === 'admin' ? 'default' : 'pointer' }};">
                                            <input type="checkbox"
                                                   name="permissions[]"
                                                   value="{{ $permissionKey }}"
                                                   data-permission-checkbox
                                                   @checked($isChecked)
                                                   @disabled($selectedRole === 'admin')
                                                   style="width:1.125rem; height:1.125rem; margin-top:0.125rem; flex-shrink:0; accent-color:var(--color-primary-600);">
                                            <span style="min-width:0;">
                                                <span style="display:block; font-size:0.875rem; font-weight:700; color:var(--text-body);">{{ $meta['label'] }}</span>
                                                <span style="display:block; font-size:0.75rem; line-height:1.5; color:var(--text-muted); margin-top:0.125rem;">{{ $meta['description'] }}</span>
                                                <code style="display:inline-block; font-size:0.6875rem; color:var(--text-muted); background:var(--surface-muted); border-radius:0.35rem; padding:0.05rem 0.35rem; margin-top:0.35rem;">{{ $permissionKey }}</code>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach

                    @if($selectedRole !== 'admin')
                        <div style="display:flex; justify-content:flex-end; gap:0.75rem; border-top:1px solid var(--border-subtle); padding-top:1rem;">
                            <a href="{{ route('admin.role-permissions.index', ['role' => $selectedRole]) }}" class="btn btn-secondary">Reset Pilihan</a>
                            <button type="submit" class="btn btn-primary">
                                <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                Simpan Perubahan
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            (function () {
                const form = document.getElementById('role-permission-form');
                if (!form) return;

                const checkboxes = () => Array.from(form.querySelectorAll('input[data-permission-checkbox]:not(:disabled)'));
                const counter = document.getElementById('permission-count');

                const updateCount = () => {
                    if (!counter) return;
                    const checked = checkboxes().filter((checkbox) => checkbox.checked).length;
                    counter.textContent = checked + ' fitur dipilih';
                };

                form.addEventListener('change', function (event) {
                    if (event.target.matches('input[data-permission-checkbox]')) {
                        const label = event.target.closest('label');
                        if (label) {
                            label.style.borderColor = event.target.checked ? 'var(--primary-soft-border)' : 'var(--border-default)';
                            label.style.background = event.target.checked ? 'var(--primary-soft-bg)' : 'var(--surface-card)';
                        }
                        updateCount();
                    }
                });

                document.getElementById('select-all-permissions')?.addEventListener('click', function () {
                    checkboxes().forEach((checkbox) => {
                        checkbox.checked = true;
                        checkbox.dispatchEvent(new Event('change', { bubbles: true }));
                    });
                    updateCount();
                });

                document.getElementById('clear-all-permissions')?.addEventListener('click', function () {
                    checkboxes().forEach((checkbox) => {
                        checkbox.checked = false;
                        checkbox.dispatchEvent(new Event('change', { bubbles: true }));
                    });
                    updateCount();
                });
            })();
        </script>
    @endpush
</x-app-layout>
