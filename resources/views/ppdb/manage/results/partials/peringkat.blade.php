@if($peringkat <= 3)
    <span class="badge" style="background:var(--warning-bg); color:var(--warning-fg); font-weight:800;">#{{ $peringkat }}</span>
@else
    <span style="font-weight:700; color:var(--text-muted);">{{ $peringkat }}</span>
@endif
