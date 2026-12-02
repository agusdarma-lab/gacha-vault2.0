@props(['item'])

@php
    $url = Route::has('items.show') ? route('items.show', $item) : null;
    $tag = $url ? 'a' : 'div';
@endphp

<article {{ $attributes->class('group flex flex-col overflow-hidden rounded-2xl border border-line bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md') }}>
    <{{ $tag }} @if ($url) href="{{ $url }}" @endif class="relative block aspect-square overflow-hidden bg-geppaku">
        @if ($item->hasImage())
            <img src="{{ $item->image_url }}" alt="{{ $item->is_mystery ? 'Item misteri' : $item->title }}" loading="lazy"
                 @class(['size-full object-cover transition group-hover:scale-105', 'scale-110 blur-xl' => $item->is_mystery])>
        @else
            <x-placeholder-image class="size-full" :icon="$item->is_mystery ? 'fa-question' : ($item->category?->icon() ?? 'fa-box-open')" />
        @endif

        @if ($item->is_mystery)
            <span class="absolute inset-0 flex items-center justify-center">
                <span class="inline-flex items-center gap-2 rounded-full bg-shikkoku/80 px-3 py-1.5 text-xs font-bold uppercase tracking-wider text-white">
                    <i class="fa-solid fa-wand-sparkles" aria-hidden="true"></i>Misteri
                </span>
            </span>
        @endif

        <span class="absolute left-3 top-3 flex gap-1.5">
            <x-badge :value="$item->condition" />
            @if ($item->status !== \App\Enums\ItemStatus::Available)
                <x-badge :value="$item->status" />
            @endif
        </span>
    </{{ $tag }}>

    <div class="flex flex-1 flex-col gap-2 p-4">
        <p class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wide text-ai-iro">
            <i class="fa-solid {{ $item->category?->icon() ?? 'fa-tag' }}" aria-hidden="true"></i>{{ $item->category?->name }}
        </p>
        <h3 class="line-clamp-2 text-sm font-bold text-tetsukon">
            @if ($url)<a href="{{ $url }}" class="hover:text-ai-iro">{{ $item->title }}</a>@else{{ $item->title }}@endif
        </h3>
        <p class="text-xs text-muted">{{ $item->series }}</p>
        <div class="mt-auto flex items-end justify-between gap-2 pt-2">
            <p class="text-base font-extrabold text-akane-iro">{{ $item->formatted_price }}</p>
            @if ($item->relationLoaded('seller') && $item->seller)
                <p class="flex items-center gap-1 text-xs text-muted"><i class="fa-solid fa-store" aria-hidden="true"></i>{{ $item->seller->username }}</p>
            @endif
        </div>
    </div>
</article>
