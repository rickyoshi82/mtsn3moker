@props(['label' => 'Mode gelap'])

<button
    type="button"
    data-theme-toggle
    role="switch"
    aria-checked="false"
    aria-label="{{ $label }}"
    title="Ganti ke mode gelap"
    class="theme-switch"
    {{ $attributes }}
>
    <span class="theme-switch-thumb" aria-hidden="true">
        <svg class="theme-switch-icon theme-switch-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="4" fill="currentColor" stroke="none"/>
            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>
        </svg>
        <svg class="theme-switch-icon theme-switch-moon" viewBox="0 0 24 24" fill="currentColor">
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
        </svg>
    </span>
</button>
