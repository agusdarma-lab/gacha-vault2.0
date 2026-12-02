@props(['matched', 'total', 'percentage', 'seller', 'inItems' => 0, 'inWishlist' => 0])

@php
    $tone = match (true) {
        $percentage >= 67 => ['bar' => '[&::-webkit-progress-value]:bg-emerald-500 [&::-moz-progress-bar]:bg-emerald-500', 'text' => 'text-emerald-700', 'label' => 'Jodoh koleksi!'],
        $percentage >= 34 => ['bar' => '[&::-webkit-progress-value]:bg-ai-iro [&::-moz-progress-bar]:bg-ai-iro', 'text' => 'text-ai-iro', 'label' => 'Cukup cocok'],
        $percentage > 0 => ['bar' => '[&::-webkit-progress-value]:bg-amber-500 [&::-moz-progress-bar]:bg-amber-500', 'text' => 'text-amber-700', 'label' => 'Sedikit cocok'],
        default => ['bar' => '[&::-webkit-progress-value]:bg-slate-300 [&::-moz-progress-bar]:bg-slate-300', 'text' => 'text-muted', 'label' => 'Belum ada yang cocok'],
    };
@endphp

<x-card {{ $attributes }}>
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="flex items-center gap-2 text-sm font-semibold text-tetsukon">
                <i class="fa-solid fa-heart-circle-check text-akane-iro" aria-hidden="true"></i>Kecocokan wishlist
            </p>
            <p class="mt-1 text-xs text-muted">{{ $matched }} dari {{ $total }} wishlist kamu cocok dengan {{ $seller }}.</p>
            <ul class="mt-2 flex flex-wrap gap-2 text-xs">
                <li class="inline-flex items-center gap-1.5 rounded-full bg-geppaku px-2.5 py-1 font-semibold text-tetsukon">
                    <i class="fa-solid fa-store text-ai-iro" aria-hidden="true"></i>{{ $inItems }} ada di etalasenya
                </li>
                <li class="inline-flex items-center gap-1.5 rounded-full bg-geppaku px-2.5 py-1 font-semibold text-tetsukon">
                    <i class="fa-solid fa-heart text-akane-iro" aria-hidden="true"></i>{{ $inWishlist }} juga ada di wishlist-nya
                </li>
            </ul>
        </div>
        <div class="text-right">
            <p class="text-3xl font-extrabold {{ $tone['text'] }}">{{ $percentage }}%</p>
            <p class="text-xs font-semibold {{ $tone['text'] }}">{{ $tone['label'] }}</p>
        </div>
    </div>
    <progress value="{{ $percentage }}" max="100" aria-label="Persentase kecocokan wishlist"
              class="mt-4 block h-3 w-full appearance-none overflow-hidden rounded-full bg-geppaku [&::-webkit-progress-bar]:bg-geppaku [&::-webkit-progress-value]:rounded-full [&::-moz-progress-bar]:rounded-full {{ $tone['bar'] }}">{{ $percentage }}%</progress>
</x-card>
