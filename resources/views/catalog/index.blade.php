@extends('layouts.app')

@section('title', 'Katalog')

@section('content')
    <section class="mb-8 overflow-hidden rounded-3xl bg-tetsukon px-6 py-10 text-white shadow-lg sm:px-10">
        <p class="text-sm font-semibold uppercase tracking-widest text-geppaku/70">Pasar Koleksi Anime</p>
        <h1 class="mt-2 max-w-2xl text-3xl font-extrabold text-white sm:text-4xl">Temukan harta karun dari dunia lain</h1>
        <p class="mt-3 max-w-xl text-sm text-geppaku/80">Figure, akrilik, plushie, artbook, hingga kartu langka dari sesama petualang. Setiap transaksi selesai menambah poin gacha-mu.</p>

        <form method="GET" action="{{ route('home') }}" class="mt-6 flex max-w-2xl flex-col gap-2 sm:flex-row" role="search">
            @if ($categoryId)
                <input type="hidden" name="category" value="{{ $categoryId }}">
            @endif
            <label for="q" class="sr-only">Cari barang</label>
            <div class="relative flex-1">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                </span>
                <input id="q" name="q" type="search" value="{{ $search }}" maxlength="100" placeholder="Cari judul atau seri, misal: Jujutsu Kaisen"
                       class="block w-full rounded-lg border-0 bg-white py-2.5 pl-9 pr-3 text-sm text-shikkoku placeholder:text-muted focus:outline-none focus:ring-2 focus:ring-akane-iro">
            </div>
            <x-button icon="fa-magnifying-glass">Cari</x-button>
        </form>
    </section>

    <nav class="mb-6 flex flex-wrap gap-2" aria-label="Filter kategori">
        @php
            $pill = 'inline-flex items-center gap-2 rounded-full border px-4 py-1.5 text-sm font-semibold transition';
            $pillActive = 'border-tetsukon bg-tetsukon text-white';
            $pillIdle = 'border-line bg-white text-tetsukon hover:border-ai-iro hover:text-ai-iro';
        @endphp
        <a href="{{ route('home', array_filter(['q' => $search])) }}" @class([$pill, $pillActive => ! $categoryId, $pillIdle => $categoryId]) @if (! $categoryId) aria-current="true" @endif>
            <i class="fa-solid fa-border-all" aria-hidden="true"></i>Semua
        </a>
        @foreach ($categories as $category)
            <a href="{{ route('home', array_filter(['category' => $category->id, 'q' => $search])) }}"
               @class([$pill, $pillActive => $categoryId === $category->id, $pillIdle => $categoryId !== $category->id])
               @if ($categoryId === $category->id) aria-current="true" @endif>
                <i class="fa-solid {{ $category->icon() }}" aria-hidden="true"></i>{{ $category->name }}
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

        <div class="mt-8">
            {{ $items->links() }}
        </div>
    @endif
@endsection
