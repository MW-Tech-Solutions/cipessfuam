@props(['height' => '48', 'light' => false])
@php
    $titleColor = $light ? '#FFFFFF' : '#0B4F32';
    $subColor = $light ? 'rgba(255,255,255,0.78)' : '#475569';
@endphp
<span {{ $attributes->merge(['class' => 'd-inline-flex align-items-center gap-2 text-decoration-none align-middle']) }}>
    <img src="{{ asset('images/cipess/logo.png') }}"
         alt="IPESS - JOSTUM Official Crest"
         style="height: {{ $height }}px; width: auto; object-fit: contain; border-radius: 50%; background: #FFFFFF; padding: 2px; box-shadow: 0 2px 6px rgba(0,0,0,0.12);">
    <span class="d-flex flex-column lh-1 text-start">
        <span style="font-family: 'Outfit', 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: {{ max(14, (int) round($height * 0.39)) }}px; color: {{ $titleColor }}; letter-spacing: -0.01em;">
            IPESS – JOSTUM
        </span>
        <span style="font-family: 'DM Sans', 'Inter', sans-serif; font-weight: 600; font-size: {{ max(8, (int) round($height * 0.175)) }}px; color: {{ $subColor }}; letter-spacing: 0.06em; text-transform: uppercase; margin-top: 3px;">
            Centre of Excellence • SPESSE
        </span>
    </span>
</span>
