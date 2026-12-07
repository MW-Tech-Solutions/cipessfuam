@props(['height' => '40', 'light' => false])
@php
    $bg = $light ? 'rgba(255,255,255,0.12)' : '#ECFDF5';
    $border = $light ? 'rgba(252,211,77,0.65)' : '#A7F3D0';
    $titleColor = $light ? '#FFFFFF' : '#0B4F32';
    $subColor = $light ? '#E2E8F0' : '#475569';
@endphp
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 245 50" height="{{ $height }}" role="img" aria-label="SPESSE Project Badge" {{ $attributes->merge(['class' => 'd-inline-block align-middle']) }}>
    <rect x="1.5" y="1.5" width="242" height="47" rx="8" fill="{{ $bg }}" stroke="{{ $border }}" stroke-width="1.5"/>
    <rect x="10" y="10" width="30" height="30" rx="6" fill="#D97706"/>
    <path d="M18 30 L25 16 L32 30 Z" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linejoin="round"/>
    <circle cx="25" cy="26" r="2.2" fill="#FFFFFF"/>
    <text x="48" y="23" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="13.5" fill="{{ $titleColor }}" letter-spacing="0.5">SPESSE PROJECT</text>
    <text x="48" y="36" font-family="'Inter', sans-serif" font-weight="500" font-size="7.3" fill="{{ $subColor }}">SUSTAINABLE PROCUREMENT, ENV. &amp; SOCIAL STANDARDS</text>
</svg>
