@props(['size' => 'w-9 h-9'])

@php($gradientId = 'hwMark'.uniqid())

{{-- Halewell heart-pulse brand mark (mirrors public/favicon.svg) --}}
<svg {{ $attributes->merge(['class' => $size.' shrink-0']) }} viewBox="0 0 64 64" fill="none" aria-hidden="true">
    <defs>
        <linearGradient id="{{ $gradientId }}" x1="6" y1="4" x2="58" y2="60" gradientUnits="userSpaceOnUse">
            <stop offset="0" stop-color="#1BB39C"/>
            <stop offset="1" stop-color="#0A6E63"/>
        </linearGradient>
    </defs>
    <rect width="64" height="64" rx="15" fill="url(#{{ $gradientId }})"/>
    <path d="M32 51C18.6 42.4 10.5 34.4 10.5 24.9C10.5 18.2 15.6 13 22 13C26.2 13 29.7 15.2 32 18.6C34.3 15.2 37.8 13 42 13C48.4 13 53.5 18.2 53.5 24.9C53.5 34.4 45.4 42.4 32 51Z" fill="#FFFFFF"/>
    <path d="M15.5 29.5H24.5L27.8 22.5L32.2 36.5L35.6 26.5L38 29.5H48.5" stroke="#0F8B7D" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
