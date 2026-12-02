@props(['icon' => 'fa-box-open', 'title', 'message' => null])

<div {{ $attributes->class('flex flex-col items-center justify-center gap-3 rounded-2xl border border-dashed border-line bg-white px-6 py-12 text-center') }}>
    <span class="flex size-14 items-center justify-center rounded-full bg-geppaku text-2xl text-ai-iro">
        <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
    </span>
    <h3 class="text-base font-bold text-tetsukon">{{ $title }}</h3>
    @if ($message)
        <p class="max-w-md text-sm text-muted">{{ $message }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-2">{{ $slot }}</div>
    @endif
</div>
