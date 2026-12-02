@extends('layouts.app')

@section('title', 'Lapak Saya')

@section('content')
    <x-page-header title="Lapak Saya" subtitle="Kelola etalase dan proses pesanan yang masuk." icon="fa-shop">
        <x-button :href="route('items.create')" icon="fa-plus">Pajang Barang</x-button>
    </x-page-header>

    <dl class="mb-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ([
            ['Tersedia', $stats['available'], 'fa-store', 'text-emerald-700'],
            ['Dipesan', $stats['booked'], 'fa-clock', 'text-amber-700'],
            ['Terjual', $stats['sold'], 'fa-circle-check', 'text-tetsukon'],
            ['Perlu dikirim', $stats['awaiting'], 'fa-truck-fast', 'text-akane-iro'],
        ] as [$label, $value, $icon, $tone])
            <x-card class="flex items-center gap-4">
                <span class="flex size-11 items-center justify-center rounded-xl bg-geppaku {{ $tone }}"><i class="fa-solid {{ $icon }}" aria-hidden="true"></i></span>
                <div>
                    <dt class="text-xs text-muted">{{ $label }}</dt>
                    <dd class="text-2xl font-extrabold text-tetsukon">{{ $value }}</dd>
                </div>
            </x-card>
        @endforeach
    </dl>

    <x-card :padding="false" class="mb-8">
        <x-slot:header>
            <h2 class="px-6 pt-6 text-lg font-bold">Pesanan Masuk</h2>
        </x-slot:header>

        @if ($incoming->isEmpty())
            <div class="p-6">
                <x-empty-state icon="fa-inbox" title="Belum ada pesanan masuk" message="Pesanan dari pembeli akan muncul di sini." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-geppaku text-left text-xs uppercase tracking-wide text-muted">
                        <tr>
                            <th scope="col" class="px-6 py-3">Pesanan</th>
                            <th scope="col" class="px-6 py-3">Pembeli</th>
                            <th scope="col" class="px-6 py-3">Status</th>
                            <th scope="col" class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($incoming as $order)
                            <tr>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-tetsukon">{{ $order->item->title }}</p>
                                    <p class="text-xs text-muted">#{{ $order->id }} &middot; {{ $order->item->formatted_price }} &middot; {{ $order->created_at->translatedFormat('d M Y H:i') }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('sellers.show', $order->buyer) }}" class="font-semibold text-ai-iro hover:underline">{{ $order->buyer->username }}</a>
                                </td>
                                <td class="px-6 py-4"><x-badge :value="$order->status" /></td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-2">
                                        @if ($order->status === \App\Enums\OrderStatus::Paid)
                                            <form method="POST" action="{{ route('orders.ship', $order) }}">
                                                @csrf
                                                @method('PATCH')
                                                <x-button size="sm" variant="secondary" icon="fa-truck-fast">Kirim</x-button>
                                            </form>
                                        @endif
                                        @if (in_array($order->status, [\App\Enums\OrderStatus::Pending, \App\Enums\OrderStatus::Paid], true))
                                            <form method="POST" action="{{ route('orders.cancel', $order) }}">
                                                @csrf
                                                @method('PATCH')
                                                <x-button size="sm" variant="danger" icon="fa-xmark">Batalkan</x-button>
                                            </form>
                                        @endif
                                        @if ($order->status === \App\Enums\OrderStatus::Pending)
                                            <span class="self-center text-xs text-muted">Menunggu pembayaran</span>
                                        @elseif ($order->status === \App\Enums\OrderStatus::Shipping)
                                            <span class="text-xs text-muted">Menunggu konfirmasi pembeli</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($incoming->hasPages())
                <div class="border-t border-line px-6 py-4">{{ $incoming->links() }}</div>
            @endif
        @endif
    </x-card>

    <x-card :padding="false">
        <x-slot:header>
            <h2 class="px-6 pt-6 text-lg font-bold">Etalase</h2>
        </x-slot:header>

        @if ($items->isEmpty())
            <div class="p-6">
                <x-empty-state icon="fa-box-open" title="Etalase masih kosong" message="Pajang barang pertamamu dan mulai berdagang.">
                    <x-button :href="route('items.create')" icon="fa-plus">Pajang Barang</x-button>
                </x-empty-state>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-geppaku text-left text-xs uppercase tracking-wide text-muted">
                        <tr>
                            <th scope="col" class="px-6 py-3">Barang</th>
                            <th scope="col" class="px-6 py-3">Harga</th>
                            <th scope="col" class="px-6 py-3">Status</th>
                            <th scope="col" class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($items as $item)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="size-12 shrink-0 overflow-hidden rounded-lg bg-geppaku">
                                            @if ($item->hasImage())
                                                <img src="{{ $item->image_url }}" alt="" class="size-full object-cover">
                                            @else
                                                <x-placeholder-image class="size-full" :icon="$item->category->icon()" label="" />
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <a href="{{ route('items.show', $item) }}" class="font-semibold text-tetsukon hover:text-ai-iro">{{ $item->title }}</a>
                                            <p class="flex flex-wrap items-center gap-1.5 text-xs text-muted">
                                                {{ $item->category->name }} &middot; {{ $item->series }}
                                                @if ($item->is_mystery)
                                                    <x-badge tone="primary" icon="fa-wand-sparkles">Misteri</x-badge>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 font-semibold text-akane-iro">{{ $item->formatted_price }}</td>
                                <td class="px-6 py-4"><x-badge :value="$item->status" /></td>
                                <td class="px-6 py-4">
                                    @can('update', $item)
                                        <div class="flex items-start justify-end gap-2">
                                            <x-button :href="route('items.edit', $item)" size="sm" variant="outline" icon="fa-pen">Ubah</x-button>
                                            <details class="group relative">
                                                <summary class="inline-flex cursor-pointer list-none items-center gap-2 rounded-lg border border-akane-iro px-3 py-1.5 text-sm font-semibold text-akane-iro hover:bg-akane-iro hover:text-white">
                                                    <i class="fa-solid fa-trash" aria-hidden="true"></i>Hapus
                                                </summary>
                                                <div class="absolute right-0 z-10 mt-2 w-56 rounded-xl border border-line bg-white p-3 text-left shadow-lg">
                                                    <p class="text-xs text-muted">Tarik barang ini dari etalase?</p>
                                                    <form method="POST" action="{{ route('items.destroy', $item) }}" class="mt-2">
                                                        @csrf
                                                        @method('DELETE')
                                                        <x-button size="sm" class="w-full" icon="fa-trash">Ya, hapus</x-button>
                                                    </form>
                                                </div>
                                            </details>
                                        </div>
                                    @else
                                        <p class="text-right text-xs text-muted">Terkunci selama {{ Str::lower($item->status->label()) }}</p>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($items->hasPages())
                <div class="border-t border-line px-6 py-4">{{ $items->links() }}</div>
            @endif
        @endif
    </x-card>
@endsection
