@if($peserta->kelulusanSudahDitolak())
    <span class="badge" style="background:var(--danger-bg); color:var(--danger-fg);">Ditolak / Perbaikan Data</span>
@elseif($peserta->status_kelulusan === 'lolos')
    <span class="badge" style="background:var(--success-bg); color:var(--success-fg);">Lolos</span>
@elseif($peserta->status_kelulusan === 'tidak_lolos')
    <span class="badge" style="background:var(--danger-bg); color:var(--danger-fg);">Tidak Lolos</span>
@else
    <span class="badge" style="background:var(--surface-muted); color:var(--text-muted);">Menunggu penetapan</span>
@endif
