@if($user->is_active)
    <span class="badge" style="background:var(--success-bg); color:var(--success-fg);">Aktif</span>
@else
    <span class="badge" style="background:var(--surface-muted); color:var(--text-muted);">Nonaktif</span>
@endif
