@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'submit',
    'icon' => null,
])

@php
    $classes = \Illuminate\Support\Arr::toCssClasses([
        'inline-flex items-center justify-center gap-2 rounded-lg font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60',
        match ($size) {
            'sm' => 'px-3 py-1.5 text-sm',
            'lg' => 'px-6 py-3 text-base',
            default => 'px-4 py-2 text-sm',
        },
        match ($variant) {
            'secondary' => 'bg-ai-iro text-white hover:bg-ai-iro/90 focus-visible:ring-ai-iro',
            'dark' => 'bg-tetsukon text-white hover:bg-tetsukon/90 focus-visible:ring-tetsukon',
            'outline' => 'border border-line bg-white text-tetsukon hover:bg-geppaku focus-visible:ring-ai-iro',
            'danger' => 'border border-akane-iro bg-white text-akane-iro hover:bg-akane-iro hover:text-white focus-visible:ring-akane-iro',
            'ghost' => 'text-ai-iro hover:bg-ai-iro/10 focus-visible:ring-ai-iro',
            default => 'bg-akane-iro text-white hover:bg-akane-iro/90 focus-visible:ring-akane-iro',
        },
    ]);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<i class="fa-solid {{ $icon }}" aria-hidden="true"></i>@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<i class="fa-solid {{ $icon }}" aria-hidden="true"></i>@endif
        {{ $slot }}
    </button>
@endif
