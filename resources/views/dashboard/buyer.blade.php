@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
    @php($pendingHours = (int) config('gacha.pending_order_hours'))

    <x-page-header title="Pesanan Saya" subtitle="Pantau perjalanan setiap barang yang kamu buru." icon="fa-bag-shopping">
        <x-badge tone="primary" icon="fa-coins" class="px-4 py-1.5 text-sm">{{ number_format($user->gacha_points, 0, ',', '.') }} poin</x-badge>
        @if (Route::has('gacha.index'))
            <x-button :href="route('gacha.index')" variant="secondary" icon="fa-dice">Ke altar gacha</x-button>
        @endif
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <x-card :padding="false">
                <x-slot:header>
                    <h2 class="px-6 pt-6 text-lg font-bold">Riwayat Pesanan</h2>
                </x-slot:header>

                @if ($orders->isEmpty())
                    <div class="p-6">
                        <x-empty-state icon="fa-cart-shopping" title="Belum ada pesanan" message="Jelajahi katalog dan temukan koleksi pertamamu.">
                            <x-button :href="route('home')" icon="fa-store">Buka katalog</x-button>
                        </x-empty-state>
                    </div>
                @else
                    <ul class="divide-y divide-line">
                        @foreach ($orders as $order)
                            @php($item = $order->item)
                            <li class="flex flex-col gap-4 px-6 py-5 sm:flex-row sm:items-center">
                                <div class="size-16 shrink-0 overflow-hidden rounded-xl bg-geppaku">
                                    @if ($item->hasImage())
                                        <img src="{{ $item->image_url }}" alt="" @class(['size-full object-cover', 'blur-md' => $item->is_mystery && $order->status !== \App\Enums\OrderStatus::Completed])>
                                    @else
                                        <x-placeholder-image class="size-full" :icon="$item->category->icon()" label="" />
                                    @endif
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <x-badge :value="$order->status" />
                                        <span class="text-xs text-muted">#{{ $order->id }} &middot; {{ $order->created_at->translatedFormat('d M Y H:i') }}</span>
                                    </div>
                                    <p class="mt-1 truncate font-semibold text-tetsukon">
                                        @if ($item->trashed())
                                            {{ $item->title }}
                                        @else
                                            <a href="{{ route('items.show', $item) }}" class="hover:text-ai-iro">{{ $item->title }}</a>
                                        @endif
                                    </p>
                                    <p class="text-sm text-muted">
                                        {{ $item->formatted_price }} &middot; penjual
                                        <a href="{{ route('sellers.show', $item->seller) }}" class="font-semibold text-ai-iro hover:underline">{{ $item->seller->username }}</a>
                                    </p>
                                    @if ($order->status === \App\Enums\OrderStatus::Pending)
                                        <p class="mt-1 flex items-center gap-1 text-xs font-medium text-amber-700">
                                            <i class="fa-solid fa-hourglass-half" aria-hidden="true"></i>
                                            Bayar sebelum {{ $order->created_at->copy()->addHours($pendingHours)->translatedFormat('d M Y H:i') }}
                                        </p>
                                    @endif
                                </div>

                                <div class="flex flex-wrap gap-2 sm:justify-end">
                                    @if ($order->status === \App\Enums\OrderStatus::Pending)
                                        <form method="POST" action="{{ route('orders.pay', $order) }}">
                                            @csrf
                                            @method('PATCH')
                                            <x-button size="sm" icon="fa-credit-card">Bayar</x-button>
                                        </form>
                                        <form method="POST" action="{{ route('orders.cancel', $order) }}">
                                            @csrf
                                            @method('PATCH')
                                            <x-button size="sm" variant="danger" icon="fa-xmark">Batalkan</x-button>
                                        </form>
                                    @elseif ($order->status === \App\Enums\OrderStatus::Paid)
                                        <span class="text-xs text-muted">Menunggu penjual mengirim</span>
                                    @elseif ($order->status === \App\Enums\OrderStatus::Shipping)
                                        <form method="POST" action="{{ route('orders.complete', $order) }}">
                                            @csrf
                                            @method('PATCH')
                                            <x-button size="sm" variant="secondary" icon="fa-box-open">Pesanan Diterima</x-button>
                                        </form>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    @if ($orders->hasPages())
                        <div class="border-t border-line px-6 py-4">{{ $orders->links() }}</div>
                    @endif
                @endif
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card id="wishlist">
                <x-slot:header>
                    <h2 class="text-lg font-bold">Wishlist</h2>
                    <i class="fa-solid fa-heart text-akane-iro" aria-hidden="true"></i>
                </x-slot:header>

                <form method="POST" action="{{ route('wishlists.store') }}" class="space-y-3">
                    @csrf
                    <x-select name="category_id" label="Kategori" :options="$categories" placeholder="Pilih kategori" required />
                    <x-input name="series" label="Seri incaran" list="series-options" maxlength="100" placeholder="Contoh: Chainsaw Man" required />
                    <datalist id="series-options">
                        @foreach ($seriesSuggestions as $series)
                            <option value="{{ $series }}"></option>
                        @endforeach
                    </datalist>
                    <x-button class="w-full" variant="secondary" icon="fa-plus">Tambah ke wishlist</x-button>
                </form>

                @if ($wishlists->isEmpty())
                    <p class="mt-4 text-sm text-muted">Belum ada wishlist. Tambahkan seri incaranmu agar kecocokan dengan penjual bisa dihitung.</p>
                @else
                    <ul class="mt-5 divide-y divide-line border-t border-line">
                        @foreach ($wishlists as $wish)
                            <li class="flex items-center justify-between gap-3 py-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-tetsukon">{{ $wish->series }}</p>
                                    <p class="flex items-center gap-1.5 text-xs text-muted"><i class="fa-solid {{ $wish->category->icon() }}" aria-hidden="true"></i>{{ $wish->category->name }}</p>
                                </div>
                                <form method="POST" action="{{ route('wishlists.destroy', $wish) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg p-2 text-muted hover:bg-akane-iro/10 hover:text-akane-iro" aria-label="Hapus wishlist {{ $wish->series }}">
                                        <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-card>

            <x-card>
                <x-slot:header>
                    <h2 class="text-lg font-bold">Mutasi Poin</h2>
                    <i class="fa-solid fa-coins text-amber-500" aria-hidden="true"></i>
                </x-slot:header>

                @if ($pointHistory->isEmpty())
                    <p class="text-sm text-muted">Belum ada mutasi poin.</p>
                @else
                    <ul class="space-y-3">
                        @foreach ($pointHistory as $entry)
                            <li class="flex items-center justify-between gap-3 text-sm">
                                <div>
                                    <p class="font-semibold text-tetsukon">{{ $entry->reason->label() }}</p>
                                    <p class="text-xs text-muted">{{ $entry->created_at->translatedFormat('d M Y H:i') }}</p>
                                </div>
                                <span @class(['font-bold', 'text-emerald-700' => $entry->amount > 0, 'text-akane-iro' => $entry->amount < 0])>
                                    {{ $entry->amount > 0 ? '+' : '' }}{{ number_format($entry->amount, 0, ',', '.') }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <x-slot:footer>
                    <p class="text-xs text-muted">
                        Transaksi selesai minimal Rp {{ number_format(config('gacha.min_order_price'), 0, ',', '.') }} memberi {{ config('gacha.order_points') }} poin untuk pembeli dan penjual, maksimal {{ config('gacha.daily_points_cap') }} poin per hari.
                    </p>
                </x-slot:footer>
            </x-card>
        </div>
    </div>
@endsection
