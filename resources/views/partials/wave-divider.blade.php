@props(['tone' => 'to-dark', 'to' => '#102d45', 'class' => 'relative -mb-px'])
@php
    $isLight = $tone === 'to-light';
    // to-dark: light section -> dark footer/next (existing Visi&Misi look)
    // to-light: dark hero -> light section (inverted palette)
    $c1 = $isLight ? '#7fb6d6' : '#b9ddef';   // top wave
    $o1 = $isLight ? '0.28' : '0.55';
    $c2 = $isLight ? '#9ed4f3' : '#4f8fb3';   // middle wave
    $o2 = $isLight ? '0.35' : '0.45';
    $c3 = $to;                                   // bottom wave matches next surface
    $o3 = '1';
@endphp
<div aria-hidden="true" class="pointer-events-none {{ $class }}">
    <svg class="block w-full h-[70px] sm:h-[100px]" viewBox="0 0 1440 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0,64 C120,90 240,100 360,86 C480,72 600,30 720,38 C840,46 960,96 1080,98 C1200,100 1320,68 1440,56 L1440,120 L0,120 Z" fill="{{ $c1 }}" fill-opacity="{{ $o1 }}"/>
        <path d="M0,86 C140,70 260,54 400,64 C540,74 660,110 800,104 C940,98 1060,58 1180,58 C1300,58 1380,76 1440,84 L1440,120 L0,120 Z" fill="{{ $c2 }}" fill-opacity="{{ $o2 }}"/>
        <path d="M0,102 C120,96 240,84 360,90 C480,96 600,118 720,114 C840,110 960,84 1080,86 C1200,88 1320,106 1440,100 L1440,120 L0,120 Z" fill="{{ $c3 }}" fill-opacity="{{ $o3 }}"/>
    </svg>
</div>
