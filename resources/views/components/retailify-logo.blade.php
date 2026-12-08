@props(['variant' => 'auto'])

@php
    // logo-light.jpg: keranjang hitam di latar terang
    $lightSrc = asset('images/logo-light.jpg');
    // logo-dark.jpg: keranjang putih di latar gelap
    $darkSrc  = asset('images/logo-dark.jpg');
@endphp

<div class="inline-flex items-center space-x-3 select-none">
    <div class="relative w-14 h-10 sm:w-16 sm:h-11 flex items-center justify-center shrink-0">
        @if ($variant === 'light')
            {{-- Latar gelap: gunakan ikon terang ($darkSrc) --}}
            <img src="{{ $darkSrc }}" alt="Retailify" class="block max-w-full max-h-full w-auto h-auto object-contain mix-blend-screen scale-110">
        @elseif ($variant === 'dark')
            {{-- Latar terang: gunakan ikon gelap ($lightSrc) --}}
            <img src="{{ $lightSrc }}" alt="Retailify" class="block max-w-full max-h-full w-auto h-auto object-contain mix-blend-multiply scale-110">
        @else
            {{-- Mode otomatis: terang pakai $lightSrc, mode gelap (html.dark) pakai $darkSrc --}}
            <img src="{{ $lightSrc }}" alt="Retailify" class="block max-w-full max-h-full w-auto h-auto object-contain mix-blend-multiply scale-110 dark:hidden">
            <img src="{{ $darkSrc }}" alt="Retailify" class="block max-w-full max-h-full w-auto h-auto object-contain mix-blend-screen scale-110 hidden dark:block">
        @endif
    </div>

    <div class="leading-tight">
        @if ($variant === 'light')
            <span class="block text-base sm:text-lg font-extrabold tracking-tight" style="color: #FFFFFF;">
                Retailify
            </span>
            <span class="block text-[9px] font-extrabold tracking-widest uppercase" style="color: #D4D4D8;">
                SMART POS
            </span>
        @elseif ($variant === 'dark')
            <span class="retailify-logo-title block text-base sm:text-lg font-extrabold tracking-tight" style="color: #09090b;">
                Retailify
            </span>
            <span class="retailify-logo-sub block text-[9px] font-extrabold tracking-widest uppercase" style="color: #52525b;">
                SMART POS
            </span>
        @else
            <span class="retailify-logo-title block text-base sm:text-lg font-extrabold tracking-tight text-zinc-950 dark:text-white">
                Retailify
            </span>
            <span class="retailify-logo-sub block text-[9px] font-extrabold tracking-widest uppercase text-zinc-500 dark:text-zinc-400">
                SMART POS
            </span>
        @endif
    </div>
</div>