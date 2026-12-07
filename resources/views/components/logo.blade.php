@props(['variant' => 'dark'])

@php
    $isLight = $variant === 'light';
    $nameColor = $isLight ? '#ffffff' : '#0A1628';
    $subColor = $isLight ? 'rgba(255,255,255,0.58)' : '#64748b';
@endphp

<a href="{{ route('home') }}" aria-label="Canobs Global Travel and Tours Limited" style="display:inline-flex;align-items:center;gap:0.7rem;text-decoration:none;">
    <img src="{{ asset('images/canobs/logo.png') }}" alt="" width="520" height="475" decoding="async" style="width:3rem;height:auto;display:block;flex-shrink:0;">
    <span style="display:flex;flex-direction:column;line-height:1;">
        <span style="font-size:1.02rem;font-weight:800;letter-spacing:0.15em;color:{{ $nameColor }};">CANOBS</span>
        <span style="font-size:0.48rem;font-weight:600;letter-spacing:0.15em;color:{{ $subColor }};margin-top:0.3rem;white-space:nowrap;">GLOBAL TRAVEL &amp; TOURS</span>
    </span>
</a>
