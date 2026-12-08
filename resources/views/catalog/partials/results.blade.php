<nav class="mb-6 flex flex-wrap gap-2" aria-label="Filter kategori" data-catalog-filters>
    @php
        $pill = 'inline-flex items-center gap-2 rounded-full border px-4 py-1.5 text-sm font-semibold transition-all duration-200 ease-out';
        $pillActive = 'border-tetsukon bg-tetsukon text-white';
        $pillIdle = 'border-line bg-white text-tetsukon hover:border-ai-iro hover:text-ai-iro';
    @endphp
    <a href="{{ route('home', array_filter(['q' => $search])) }}" @class([$pill, $pillActive => ! $categoryId, $pillIdle => $categoryId]) @if (! $categoryId) aria-current="true" @endif>
        <i class="fa-solid fa-border-all" aria-hidden="true"></i>Semua
    </a>
    @foreach ($categories as $category)
        <a href="{{ route('home', array_filter(['category' => $category['id'], 'q' => $search])) }}"
           @class([$pill, $pillActive => $categoryId === $category['id'], $pillIdle => $categoryId !== $category['id']])
           @if ($categoryId === $category['id']) aria-current="true" @endif>
            <i class="fa-solid {{ $category['icon'] }}" aria-hidden="true"></i>{{ $category['name'] }}
        </a>
    @endforeach
</nav>

@if ($search !== '')
    <p class="mb-4 text-sm text-muted">
        Hasil pencarian untuk <span class="font-semibold text-tetsukon">"{{ $search }}"</span>: {{ $items->total() }} barang.
    </p>
@endif

@if ($items->isEmpty())
    <x-empty-state icon="fa-compass" title="Belum ada harta di sini" message="Tidak ada barang tersedia yang cocok. Coba kata kunci atau kategori lain.">
        @if ($search !== '' || $categoryId)
            <x-button :href="route('home')" variant="outline" icon="fa-rotate-left">Reset filter</x-button>
        @endif
    </x-empty-state>
@else
    <div class="grid grid-cols-2 gap-4 sm:gap-6 md:grid-cols-3 lg:grid-cols-4">
        @foreach ($items as $item)
            <x-item-card :item="$item" />
        @endforeach
    </div>

    <div class="mt-8" data-catalog-pagination>
        {{ $items->links() }}
    </div>
@endif
