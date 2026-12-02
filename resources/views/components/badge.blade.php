@props(['value' => null, 'tone' => null, 'icon' => null])

@php
    $tone ??= $value?->tone() ?? 'neutral';
    $label = $slot->isEmpty() ? $value?->label() : $slot;
@endphp

<span {{ $attributes->class([
    'inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset whitespace-nowrap',
    match ($tone) {
        'success' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'warning' => 'bg-amber-50 text-amber-800 ring-amber-600/25',
        'danger' => 'bg-akane-iro/10 text-akane-iro ring-akane-iro/25',
        'info' => 'bg-ai-iro/10 text-ai-iro ring-ai-iro/25',
        'primary' => 'bg-tetsukon text-white ring-tetsukon',
        default => 'bg-slate-100 text-muted ring-slate-500/20',
    },
]) }}>
    @if ($icon)<i class="fa-solid {{ $icon }}" aria-hidden="true"></i>@endif
    {{ $label }}
</span>
