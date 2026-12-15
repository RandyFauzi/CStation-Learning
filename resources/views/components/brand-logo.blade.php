@props([
    'href' => route('home'),
    'tag' => null,
    'size' => 'md',
])

@php
    $imgClass = match ($size) {
        'sm' => 'w-8 h-8',
        'lg' => 'w-11 h-11',
        default => 'w-9 h-9',
    };
    $textClass = match ($size) {
        'sm' => 'text-sm',
        'lg' => 'text-xl',
        default => 'text-base sm:text-lg',
    };
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 group w-fit']) }}>
    <img src="{{ asset('images/logo.webp') }}"
         alt="CStation Logo"
         class="{{ $imgClass }} object-contain shrink-0 drop-shadow-sm group-hover:scale-105 transition" />
    <span class="font-extrabold {{ $textClass }} tracking-tight text-slate-900 leading-none">
        CStation @if($tag)<span class="ml-0.5 text-[10px] font-extrabold text-[#F96B27] uppercase tracking-wider">{{ $tag }}</span>@endif
    </span>
</a>
