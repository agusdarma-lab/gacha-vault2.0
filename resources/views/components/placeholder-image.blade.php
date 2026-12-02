@props(['icon' => 'fa-box-open', 'label' => 'Belum ada foto'])

<div {{ $attributes->class('flex flex-col items-center justify-center gap-2 bg-gradient-to-br from-tetsukon via-ai-iro to-shikkoku text-white/70') }} role="img" aria-label="{{ $label }}">
    <i class="fa-solid {{ $icon }} text-4xl" aria-hidden="true"></i>
    <span class="text-xs font-semibold uppercase tracking-wider">{{ $label }}</span>
</div>
