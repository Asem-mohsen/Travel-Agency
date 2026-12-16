@props(['size' => 40])
{{-- The Pharos of Alexandria: stepped tower with a lit beacon. Tower takes the text colour; beacon uses the brand accent. --}}
<svg {{ $attributes->merge(['class' => 'shrink-0']) }} width="{{ $size * 0.84 }}" height="{{ $size }}" viewBox="0 0 42 50" fill="none" aria-hidden="true" focusable="false">
    <path d="M21 9.5 3 5.5v7.5L21 10.5Z M21 9.5l18-4v7.5L21 10.5Z" fill="var(--brand-accent, #B8893B)" opacity=".38"/>
    <path d="M21 1.5c3.2 3.6 3.6 6.6 0 9.8-3.6-3.2-3.2-6.2 0-9.8Z" fill="var(--brand-accent, #B8893B)"/>
    <path d="M17.5 12.5h7v5.5h-7Z" fill="currentColor"/>
    <path d="M15.8 19.5h10.4l1.1 10.5H14.7Z" fill="currentColor"/>
    <path d="M12.6 31.5h16.8l2.1 14H10.5Z" fill="currentColor"/>
    <path d="M19.2 38.5a1.8 1.8 0 0 1 3.6 0v7h-3.6Z" fill="var(--brand-accent, #B8893B)"/>
    <rect x="6" y="46.5" width="30" height="2.4" rx="1.2" fill="currentColor"/>
</svg>
