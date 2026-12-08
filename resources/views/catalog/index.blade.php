@extends('layouts.app')

@section('title', 'Katalog')

@section('content')
    <section class="mb-8 overflow-hidden rounded-3xl bg-tetsukon px-6 py-10 text-white shadow-lg sm:px-10">
        <p class="text-sm font-semibold uppercase tracking-widest text-geppaku/70">Pasar Koleksi Anime</p>
        <h1 class="mt-2 max-w-2xl text-3xl font-extrabold text-white sm:text-4xl">Temukan harta karun dari dunia lain</h1>
        <p class="mt-3 max-w-xl text-sm text-geppaku/80">Figure, akrilik, plushie, artbook, hingga kartu langka dari sesama petualang. Setiap transaksi selesai menambah poin gacha-mu.</p>

        <form method="GET" action="{{ route('home') }}" class="mt-6 flex max-w-2xl flex-col gap-2 sm:flex-row" role="search" data-catalog-search>
            <input type="hidden" name="category" value="{{ $categoryId }}" @disabled(! $categoryId) data-catalog-category-input>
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

    <div id="catalog-results" data-catalog-results>
        @include('catalog.partials.results')
    </div>
@endsection
