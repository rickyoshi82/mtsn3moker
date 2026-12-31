@props(['status', 'label' => null])

@php
    $styles = [
        'belum_lunas'   => 'background:var(--danger-bg); color:var(--danger-fg);',
        'sebagian'      => 'background:var(--warning-bg); color:var(--warning-fg);',
        'lunas'         => 'background:var(--success-bg); color:var(--success-fg);',
        'batal'         => 'background:var(--surface-muted); color:var(--text-muted);',
        'pending'       => 'background:var(--warning-bg); color:var(--warning-fg);',
        'terverifikasi' => 'background:var(--success-bg); color:var(--success-fg);',
        'ditolak'       => 'background:var(--danger-bg); color:var(--danger-fg);',
        'dibukukan'     => 'background:var(--success-bg); color:var(--success-fg);',
        'dibatalkan'    => 'background:var(--surface-muted); color:var(--text-muted);',
    ];

    $labels = [
        'belum_lunas'   => 'Belum Lunas',
        'sebagian'      => 'Dibayar Sebagian',
        'lunas'         => 'Lunas',
        'batal'         => 'Dibatalkan',
        'pending'       => 'Menunggu Verifikasi',
        'terverifikasi' => 'Terverifikasi',
        'ditolak'       => 'Ditolak',
        'dibukukan'     => 'Dibukukan',
        'dibatalkan'    => 'Dibatalkan',
    ];
@endphp

<span class="badge" style="{{ $styles[$status] ?? 'background:var(--surface-muted); color:var(--text-muted);' }}">
    {{ $label ?? ($labels[$status] ?? $status) }}
</span>
