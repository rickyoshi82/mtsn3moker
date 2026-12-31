@props(['name' => 'star'])

<svg {{ $attributes->merge([
    'width' => '24',
    'height' => '24',
    'viewBox' => '0 0 24 24',
    'fill' => 'none',
    'stroke' => 'currentColor',
    'stroke-width' => '1.7',
    'stroke-linecap' => 'round',
    'stroke-linejoin' => 'round',
    'aria-hidden' => 'true',
]) }}>
    @switch($name)
        @case('book')
            <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5v-16Z"/>
            <path d="M4 5.5v16"/>
            <path d="M8 7h8M8 11h6"/>
            @break

        @case('quran')
            <path d="M5 4.5A2.5 2.5 0 0 1 7.5 2H19v17H7.5A2.5 2.5 0 0 0 5 21.5v-17Z"/>
            <path d="M5 21.5V4.5"/>
            <path d="M13.5 7.5c1.8-.6 3.2.3 3.2 2.1c0 1.6-1.2 2.9-2.9 3.4"/>
            <path d="M14.8 7.2l.4 1.2l1.2.4l-1.2.4l-.4 1.2l-.4-1.2l-1.2-.4l1.2-.4l.4-1.2Z"/>
            @break

        @case('mosque')
            <path d="M12 3c2.4 1.8 3.8 3.9 3.8 6.2H8.2C8.2 6.9 9.6 4.8 12 3Z"/>
            <path d="M5 21v-7.2c0-1.4.8-2.6 2-3.2M19 21v-7.2c0-1.4-.8-2.6-2-3.2"/>
            <path d="M4 21V9.5M20 21V9.5"/>
            <path d="M8 21v-5.4a4 4 0 0 1 8 0V21"/>
            <path d="M4 9.5c-.8 0-1.3-.7-1-1.4l1-2.1M20 9.5c.8 0 1.3-.7 1-1.4l-1-2.1"/>
            @break

        @case('trophy')
            <path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/>
            <path d="M8 6H5.5a2.5 2.5 0 0 0 0 5H8M16 6h2.5a2.5 2.5 0 0 1 0 5H16"/>
            <path d="M12 13v4"/>
            <path d="M9 21h6M10 17h4l1 4H9l1-4Z"/>
            @break

        @case('science')
            <path d="M9 3h6"/>
            <path d="M10 3v5.5L5.4 17a2.2 2.2 0 0 0 1.9 3.3h9.4a2.2 2.2 0 0 0 1.9-3.3L14 8.5V3"/>
            <path d="M7.5 14h9"/>
            <path d="M11 17.2h.01M13.4 18.4h.01"/>
            @break

        @case('users')
            <path d="M16 20v-1.5a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4V20"/>
            <circle cx="9.5" cy="7.5" r="3.5"/>
            <path d="M21 20v-1.5a4 4 0 0 0-3-3.9"/>
            <path d="M16 4.1a3.5 3.5 0 0 1 0 6.8"/>
            @break

        @case('heart')
            <path d="M12 20.3 4.9 13.2a4.6 4.6 0 0 1 6.5-6.5l.6.6.6-.6a4.6 4.6 0 0 1 6.5 6.5L12 20.3Z"/>
            @break

        @case('laptop')
            <rect x="4" y="5" width="16" height="11" rx="2"/>
            <path d="M2 19h20M9.5 19l.5 1.5h4l.5-1.5"/>
            @break

        @case('pencil')
            <path d="m4 20 1.2-4.2L16.6 4.4a2 2 0 0 1 2.8 0l.2.2a2 2 0 0 1 0 2.8L8.2 18.8 4 20Z"/>
            <path d="m14.8 6.2 3 3"/>
            @break

        @default
            <path d="m12 3 2.6 5.4 5.9.8-4.3 4.1 1 5.8-5.2-2.8L6.8 19l1-5.8L3.5 9.2l5.9-.8L12 3Z"/>
    @endswitch
</svg>
