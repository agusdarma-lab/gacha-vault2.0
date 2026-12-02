@props(['title', 'subtitle' => null, 'icon' => null])

<div {{ $attributes->class('mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between') }}>
    <div>
        <h1 class="flex items-center gap-3 text-2xl font-extrabold tracking-tight text-tetsukon sm:text-3xl">
            @if ($icon)
                <span class="flex size-10 items-center justify-center rounded-xl bg-tetsukon text-lg text-white">
                    <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
                </span>
            @endif
            {{ $title }}
        </h1>
        @if ($subtitle)
            <p class="mt-2 text-sm text-muted">{{ $subtitle }}</p>
        @endif
    </div>
    @if ($slot->isNotEmpty())
        <div class="flex flex-wrap items-center gap-2">{{ $slot }}</div>
    @endif
</div>
