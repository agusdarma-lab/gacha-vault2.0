@extends('layouts.app')

@section('title', $item->title)

@section('content')
    <nav class="mb-6 text-sm text-muted" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="font-semibold text-ai-iro hover:underline">Katalog</a>
        <i class="fa-solid fa-chevron-right mx-2 text-xs" aria-hidden="true"></i>
        <a href="{{ route('home', ['category' => $item->category_id]) }}" class="font-semibold text-ai-iro hover:underline">{{ $item->category->name }}</a>
    </nav>

    <div class="grid gap-8 lg:grid-cols-2">
        <div class="relative aspect-square overflow-hidden rounded-3xl border border-line bg-white shadow-sm">
            @if ($item->hasImage())
                <img src="{{ $item->image_url }}" alt="{{ $item->is_mystery ? 'Item misteri' : $item->title }}"
                     @class(['size-full object-cover', 'scale-110 blur-2xl' => $item->is_mystery])>
            @else
                <x-placeholder-image class="size-full" :icon="$item->is_mystery ? 'fa-question' : $item->category->icon()" />
            @endif

            @if ($item->is_mystery)
                <div class="absolute inset-0 flex flex-col items-center justify-center gap-2 text-center text-white">
                    <span class="flex size-16 items-center justify-center rounded-full bg-shikkoku/80 text-2xl">
                        <i class="fa-solid fa-wand-sparkles" aria-hidden="true"></i>
                    </span>
                    <span class="rounded-full bg-shikkoku/80 px-4 py-1.5 text-sm font-bold">Isi barang dirahasiakan</span>
                </div>
            @endif
        </div>

        <div class="flex flex-col gap-6">
            <div>
                <div class="flex flex-wrap gap-2">
                    <x-badge :value="$item->status" />
                    <x-badge :value="$item->condition" />
                    @if ($item->is_mystery)
                        <x-badge tone="primary" icon="fa-wand-sparkles">Misteri</x-badge>
                    @endif
                </div>
                <h1 class="mt-3 text-2xl font-extrabold leading-tight sm:text-3xl">{{ $item->title }}</h1>
                <p class="mt-2 flex items-center gap-2 text-sm text-muted">
                    <i class="fa-solid fa-film" aria-hidden="true"></i>Seri: <span class="font-semibold text-tetsukon">{{ $item->series }}</span>
                </p>
                <p class="mt-4 text-3xl font-extrabold text-akane-iro">{{ $item->formatted_price }}</p>
            </div>

            <x-card>
                <dl class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-muted">Kategori</dt>
                        <dd class="mt-1 flex items-center gap-2 font-semibold text-tetsukon"><i class="fa-solid {{ $item->category->icon() }}" aria-hidden="true"></i>{{ $item->category->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted">Kondisi</dt>
                        <dd class="mt-1 font-semibold text-tetsukon">{{ $item->condition->description() }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted">Diunggah</dt>
                        <dd class="mt-1 font-semibold text-tetsukon">{{ $item->created_at->translatedFormat('d F Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted">Status</dt>
                        <dd class="mt-1 font-semibold text-tetsukon">{{ $item->status->label() }}</dd>
                    </div>
                </dl>
            </x-card>

            <x-card>
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="flex size-11 items-center justify-center rounded-full bg-tetsukon text-white">
                            <i class="fa-solid fa-store" aria-hidden="true"></i>
                        </span>
                        <div>
                            <p class="text-xs text-muted">Dijual oleh</p>
                            <p class="font-bold text-tetsukon">{{ $item->seller->username }}</p>
                        </div>
                    </div>
                    <x-button :href="route('sellers.show', $item->seller)" variant="outline" size="sm" icon="fa-user">Lihat profil</x-button>
                </div>
            </x-card>

            @if ($canBuy)
                <form method="POST" action="{{ route('orders.store') }}">
                    @csrf
                    <input type="hidden" name="item_id" value="{{ $item->id }}">
                    <x-button size="lg" class="w-full" icon="fa-cart-shopping">Beli Sekarang</x-button>
                    <p class="mt-2 text-center text-xs text-muted">Barang akan dipesan untukmu selama {{ config('gacha.pending_order_hours') }} jam sampai pembayaran dilakukan.</p>
                </form>
            @elseif ($isSeller)
                <div class="flex items-center gap-3 rounded-xl border border-ai-iro/30 bg-ai-iro/10 px-4 py-3 text-sm font-medium text-ai-iro">
                    <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                    Ini barang milikmu sendiri.
                    @if (Route::has('items.edit'))
                        <a href="{{ route('items.edit', $item) }}" class="ml-auto font-semibold underline">Ubah barang</a>
                    @endif
                </div>
            @elseif ($showLoginPrompt)
                <x-button :href="route('login')" size="lg" class="w-full" icon="fa-right-to-bracket">Masuk untuk membeli</x-button>
            @elseif ($item->status !== \App\Enums\ItemStatus::Available)
                <div class="flex items-center gap-3 rounded-xl border border-line bg-white px-4 py-3 text-sm font-medium text-muted">
                    <i class="fa-solid fa-lock" aria-hidden="true"></i>
                    Barang ini sedang {{ Str::lower($item->status->label()) }} dan tidak bisa dibeli.
                </div>
            @endif
        </div>
    </div>
@endsection
