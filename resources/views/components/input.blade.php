@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'hint' => null,
    'icon' => null,
])

@php
    $id = $attributes->get('id', $name);
    $hasError = $errors->has($name);
    $current = $type === 'password' ? null : old($name, $value);
@endphp

<div class="space-y-1.5">
    @if ($label)
        <label for="{{ $id }}" class="block text-sm font-semibold text-tetsukon">
            {{ $label }}
            @if ($attributes->has('required'))<span class="text-akane-iro" aria-hidden="true">*</span>@endif
        </label>
    @endif

    <div class="relative">
        @if ($icon)
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted">
                <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
            </span>
        @endif

        @if ($type === 'textarea')
            <textarea id="{{ $id }}" name="{{ $name }}"
                @if ($hasError) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
                {{ $attributes->except('id')->class([
                    'block w-full rounded-lg border bg-white px-3 py-2 text-sm text-shikkoku shadow-sm placeholder:text-muted focus:outline-none focus:ring-2',
                    'pl-9' => $icon,
                    'border-akane-iro focus:ring-akane-iro/30' => $hasError,
                    'border-line focus:border-ai-iro focus:ring-ai-iro/30' => ! $hasError,
                ]) }}>{{ $current }}</textarea>
        @else
            <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
                @if (! is_null($current)) value="{{ $current }}" @endif
                @if ($hasError) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
                {{ $attributes->except('id')->class([
                    'block w-full rounded-lg border bg-white px-3 py-2 text-sm text-shikkoku shadow-sm placeholder:text-muted focus:outline-none focus:ring-2',
                    'pl-9' => $icon,
                    'border-akane-iro focus:ring-akane-iro/30' => $hasError,
                    'border-line focus:border-ai-iro focus:ring-ai-iro/30' => ! $hasError,
                ]) }}>
        @endif
    </div>

    @error($name)
        <p id="{{ $id }}-error" class="text-xs font-medium text-akane-iro">{{ $message }}</p>
    @elseif ($hint)
        <p class="text-xs text-muted">{{ $hint }}</p>
    @enderror
</div>
