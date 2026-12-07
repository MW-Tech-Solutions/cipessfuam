@props(['height' => '40', 'light' => false])
@php
    $stroke = $light ? '#FFFFFF' : '#0B4F32';
    $textColor = $light ? '#FFFFFF' : '#0F172A';
    $subColor = $light ? '#CBD5E1' : '#64748B';
@endphp
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 215 48" height="{{ $height }}" role="img" aria-label="The World Bank Partner Mark" {{ $attributes->merge(['class' => 'd-inline-block align-middle']) }}>
    <!-- Globe Grid Icon -->
    <circle cx="24" cy="24" r="17" fill="none" stroke="{{ $stroke }}" stroke-width="2"/>
    <ellipse cx="24" cy="24" rx="8.5" ry="17" fill="none" stroke="{{ $stroke }}" stroke-width="1.4"/>
    <line x1="7" y1="24" x2="41" y2="24" stroke="{{ $stroke }}" stroke-width="1.4"/>
    <path d="M10.5 15 Q24 19 37.5 15" fill="none" stroke="{{ $stroke }}" stroke-width="1.2"/>
    <path d="M10.5 33 Q24 29 37.5 33" fill="none" stroke="{{ $stroke }}" stroke-width="1.2"/>
    <!-- Wordmark -->
    <text x="50" y="23" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="13.5" fill="{{ $textColor }}" letter-spacing="0.6">THE WORLD BANK</text>
    <text x="50" y="36" font-family="'Inter', sans-serif" font-weight="600" font-size="7.8" fill="{{ $subColor }}" letter-spacing="0.5">IBRD • IDA | SPESSE SPONSOR</text>
</svg>
