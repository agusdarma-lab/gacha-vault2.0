@props([
    'name',
    'label' => null,
    'options' => [],
    'selected' => null,
    'placeholder' => null,
    'hint' => null,
])

@php
    $id = $attributes->get('id', $name);
    $hasError = $errors->has($name);
    $current = (string) old($name, $selected instanceof \BackedEnum ? $selected->value : $selected);
@endphp

<div class="space-y-1.5">
    @if ($label)
        <label for="{{ $id }}" class="block text-sm font-semibold text-tetsukon">
            {{ $label }}
            @if ($attributes->has('required'))<span class="text-akane-iro" aria-hidden="true">*</span>@endif
        </label>
    @endif

    <select id="{{ $id }}" name="{{ $name }}"
        @if ($hasError) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
        {{ $attributes->except('id')->class([
            'block w-full rounded-lg border bg-white px-3 py-2 text-sm text-shikkoku shadow-sm focus:outline-none focus:ring-2',
            'border-akane-iro focus:ring-akane-iro/30' => $hasError,
            'border-line focus:border-ai-iro focus:ring-ai-iro/30' => ! $hasError,
        ]) }}>
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $value => $text)
            <option value="{{ $value }}" @selected($current === (string) $value)>{{ $text }}</option>
        @endforeach
    </select>

    @error($name)
        <p id="{{ $id }}-error" class="text-xs font-medium text-akane-iro">{{ $message }}</p>
    @elseif ($hint)
        <p class="text-xs text-muted">{{ $hint }}</p>
    @enderror
</div>
