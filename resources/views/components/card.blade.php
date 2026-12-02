@props(['padding' => true])

<div {{ $attributes->class(['rounded-2xl border border-line bg-white shadow-sm', 'p-6' => $padding]) }}>
    @isset($header)
        <div class="mb-4 flex items-center justify-between gap-3 border-b border-line pb-4">
            {{ $header }}
        </div>
    @endisset

    {{ $slot }}

    @isset($footer)
        <div class="mt-4 border-t border-line pt-4">
            {{ $footer }}
        </div>
    @endisset
</div>
