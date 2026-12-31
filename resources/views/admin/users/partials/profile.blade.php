<span style="font-weight:600; color:var(--text-strong);">
    {{ $user->name }}
    @if(auth()->id() === $user->id)
        <span style="font-size:0.7rem; font-weight:600; color:var(--text-muted);">(Anda)</span>
    @endif
</span>
<span style="display:block; font-size:0.75rem; color:var(--text-muted);">{{ $user->email }}</span>
@if($user->employeeProfile)
    <a href="{{ route('admin.employees.edit', $user->employeeProfile) }}" style="display:inline-flex; align-items:center; gap:0.25rem; margin-top:0.25rem; font-size:0.7rem; font-weight:600; color:var(--info-fg); text-decoration:none;">
        <span class="badge badge-role-{{ $user->employeeProfile->jenis_pegawai }}" style="font-size:0.625rem;">{{ ucfirst($user->employeeProfile->jenis_pegawai) }}</span>
        NIP {{ $user->employeeProfile->nip ?: '-' }}
    </a>
@elseif($user->studentProfile)
    <a href="{{ route('admin.students.edit', $user->studentProfile) }}" style="display:inline-flex; align-items:center; gap:0.25rem; margin-top:0.25rem; font-size:0.7rem; font-weight:600; color:var(--danger-fg); text-decoration:none;">
        <span class="badge badge-role-siswa" style="font-size:0.625rem;">Siswa</span>
        NIS {{ $user->studentProfile->nis }}
    </a>
@else
    <span style="display:block; margin-top:0.25rem; font-size:0.7rem; color:var(--text-muted);">Akun mandiri (tanpa profil)</span>
@endif
