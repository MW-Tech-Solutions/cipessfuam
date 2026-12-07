@props(['height' => '44', 'light' => false])
@php
    $textColor = $light ? '#FFFFFF' : '#0F172A';
    $subColor = $light ? '#CBD5E1' : '#475569';
@endphp
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 285 60" height="{{ $height }}" role="img" aria-label="Joseph Sarwuan Tarka University, Makurdi Emblem" {{ $attributes->merge(['class' => 'd-inline-block align-middle']) }}>
    <!-- University Shield -->
    <path d="M28 5 L50 12 V29 C50 42 40.5 50.5 28 55 C15.5 50.5 6 42 6 29 V12 Z" fill="#157347" stroke="#D97706" stroke-width="2.2"/>
    <!-- Technological Gear Motif -->
    <circle cx="28" cy="24" r="7.5" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-dasharray="3.2 2"/>
    <circle cx="28" cy="24" r="3" fill="#FCD34D"/>
    <!-- Agricultural Leaf / Grain Motifs -->
    <path d="M16 36 C20 33 24 35 28 41 C22 42 18 40 16 36 Z" fill="#A7F3D0"/>
    <path d="M40 36 C36 33 32 35 28 41 C34 42 38 40 40 36 Z" fill="#A7F3D0"/>
    <line x1="28" y1="33" x2="28" y2="46" stroke="#FCD34D" stroke-width="1.6"/>
    <!-- Title -->
    <text x="60" y="24" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="11.5" fill="{{ $textColor }}">JOSEPH SARWUAN TARKA</text>
    <text x="60" y="38" font-family="'Plus Jakarta Sans', sans-serif" font-weight="700" font-size="11" fill="{{ $textColor }}">UNIVERSITY, MAKURDI</text>
    <text x="60" y="50" font-family="'Inter', sans-serif" font-weight="600" font-size="8.2" fill="{{ $subColor }}" letter-spacing="0.6">JOSTUM • HOST INSTITUTION</text>
</svg>
