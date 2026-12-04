@props(['tone' => 'dark', 'tagline' => true, 'size' => 'md'])
@php
    $dim = match ($size) { 'sm' => 'w-9 h-9', 'lg' => 'w-14 h-14', default => 'w-11 h-11' };
    $word = match ($size) { 'sm' => 'text-xl', 'lg' => 'text-4xl', default => 'text-[26px]' };
    $tag = match ($size) { 'sm' => 'text-xs', 'lg' => 'text-base', default => 'text-[13px]' };
    $wordColor = $tone === 'light' ? 'text-white' : 'text-plum';
    $tagColor = $tone === 'light' ? 'text-lilac' : 'text-muted';
    $lingkaran = $tone === 'light' ? '#F6F2EF' : '#53364B';
    $garis = $tone === 'light' ? '#53364B' : '#F6F2EF';
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    <svg class="{{ $dim }} shrink-0" viewBox="0 0 48 48" aria-hidden="true">
        <circle cx="24" cy="24" r="24" fill="{{ $lingkaran }}"/>
        <g fill="none" stroke="{{ $garis }}" stroke-width="2.35" stroke-linecap="round" stroke-linejoin="round">
            <path d="M13.2 35.2V22.5a10.725 10.725 0 0 1 21.45 0V35.2"/>
            <path d="M19.6 35.2V17.7H22a5.65 5.65 0 0 1 0 11.3h-2.4"/>
        </g>
        <circle cx="23.7" cy="23.3" r="1.35" fill="{{ $garis }}"/>
    </svg>
    <span class="flex flex-col justify-center leading-none">
        <span class="font-editorial font-semibold tracking-tight {{ $word }} {{ $wordColor }}">Ruang Puan</span>
        @if ($tagline)
            <span class="mt-1.5 font-normal {{ $tag }} {{ $tagColor }}">Ruang untuk didengar.</span>
        @endif
    </span>
</span>