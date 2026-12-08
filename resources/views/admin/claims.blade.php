@extends('layouts.app')

@section('title', 'Admin Klaim')

@section('content')
    @php
        $statusOptions = collect(\App\Enums\ItemStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])->all();
        $conditionOptions = \App\Enums\ItemCondition::options();
        $categoryOptions = collect($categories)->pluck('name', 'id')->all();
        $hasItemFilters = $filters['q'] !== '' || $filters['status'] || $filters['condition'] || $filters['category'];
        $tabs = [
            'claims' => ['Klaim Hadiah', 'fa-truck-ramp-box', $stats['pendingClaims']],
            'items' => ['Daftar Barang', 'fa-boxes-stacked', $stats['items']],
        ];
    @endphp

    <x-page-header title="Markas Admin" subtitle="Ringkasan guild, antrean pengiriman hadiah gacha fisik, dan seluruh barang di platform." icon="fa-shield-halved" />

    <dl class="mb-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ([
            ['Petualang', $stats['users'], 'fa-users', 'text-ai-iro'],
            ['Barang', $stats['items'], 'fa-boxes-stacked', 'text-tetsukon'],
            ['Pesanan aktif', $stats['openOrders'], 'fa-receipt', 'text-amber-700'],
            ['Klaim menunggu', $stats['pendingClaims'], 'fa-truck-ramp-box', 'text-akane-iro'],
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

    <div class="mb-6 flex gap-2 border-b border-line" role="tablist" aria-label="Bagian admin" data-admin-tabs>
        @foreach ($tabs as $key => [$label, $icon, $count])
            <a href="{{ route('admin.claims.index', ['tab' => $key]) }}" role="tab" id="tab-{{ $key }}"
               aria-controls="panel-{{ $key }}" aria-selected="{{ $tab === $key ? 'true' : 'false' }}" data-admin-tab="{{ $key }}"
               class="-mb-px inline-flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-semibold transition-all duration-200 ease-out aria-selected:border-akane-iro aria-selected:text-tetsukon aria-[selected=false]:border-transparent aria-[selected=false]:text-muted aria-[selected=false]:hover:text-tetsukon">
                <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>{{ $label }}
                <span class="rounded-full bg-geppaku px-2 py-0.5 text-xs text-tetsukon">{{ $count }}</span>
            </a>
        @endforeach
    </div>

    {{-- Claims panel --}}
    <section id="panel-claims" role="tabpanel" aria-labelledby="tab-claims" data-admin-panel="claims" @if ($tab !== 'claims') hidden @endif>
        <x-card :padding="false" class="mb-8">
            <x-slot:header>
                <h2 class="px-6 pt-6 text-lg font-bold">Klaim Menunggu Pengiriman</h2>
            </x-slot:header>

            @if ($claims->isEmpty())
                <div class="p-6">
                    <x-empty-state icon="fa-circle-check" title="Antrean kosong" message="Semua hadiah fisik yang diklaim sudah dikirim." />
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-geppaku text-left text-xs uppercase tracking-wide text-muted">
                            <tr>
                                <th scope="col" class="px-6 py-3">Hadiah</th>
                                <th scope="col" class="px-6 py-3">Petualang</th>
                                <th scope="col" class="px-6 py-3">Alamat pengiriman</th>
                                <th scope="col" class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($claims as $claim)
                                <tr class="align-top">
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-tetsukon">{{ $claim->reward_name }}</p>
                                        <p class="text-xs text-muted">#{{ $claim->id }} &middot; diklaim {{ $claim->claimed_at?->translatedFormat('d M Y H:i') }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('sellers.show', $claim->user) }}" class="font-semibold text-ai-iro hover:underline">{{ $claim->user->username }}</a>
                                    </td>
                                    <td class="max-w-sm whitespace-pre-line px-6 py-4 text-tetsukon">{{ $claim->shipping_address }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <form method="POST" action="{{ route('admin.claims.ship', $claim) }}">
                                            @csrf
                                            @method('PATCH')
                                            <x-button size="sm" variant="secondary" icon="fa-truck-fast">Tandai dikirim</x-button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($claims->hasPages())
                    <div class="border-t border-line px-6 py-4">{{ $claims->links() }}</div>
                @endif
            @endif
        </x-card>

        <x-card>
            <x-slot:header>
                <h2 class="text-lg font-bold">Baru Dikirim</h2>
            </x-slot:header>

            @if ($shipped->isEmpty())
                <p class="text-sm text-muted">Belum ada hadiah yang dikirim.</p>
            @else
                <ul class="divide-y divide-line">
                    @foreach ($shipped as $draw)
                        <li class="flex items-center justify-between gap-3 py-3 text-sm">
                            <div>
                                <p class="font-semibold text-tetsukon">{{ $draw->reward_name }}</p>
                                <p class="text-xs text-muted">{{ $draw->user->username }} &middot; {{ $draw->shipped_at?->translatedFormat('d M Y H:i') }}</p>
                            </div>
                            <x-badge :value="$draw->status" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-card>
    </section>

    {{-- Items panel --}}
    <section id="panel-items" role="tabpanel" aria-labelledby="tab-items" data-admin-panel="items" @if ($tab !== 'items') hidden @endif>
        <div class="mb-4 flex flex-wrap gap-2" aria-label="Ringkasan status barang">
            @foreach (\App\Enums\ItemStatus::cases() as $status)
                <a href="{{ route('admin.claims.index', array_filter(['tab' => 'items', 'q' => $filters['q'], 'category' => $filters['category'], 'condition' => $filters['condition']?->value, 'status' => $filters['status'] === $status ? null : $status->value])) }}"
                   @class([
                       'inline-flex items-center gap-2 rounded-full border px-3 py-1 text-xs font-semibold transition-all duration-200 ease-out',
                       'border-tetsukon bg-tetsukon text-white' => $filters['status'] === $status,
                       'border-line bg-white text-tetsukon hover:border-ai-iro hover:text-ai-iro' => $filters['status'] !== $status,
                   ])>
                    {{ $status->label() }}
                    <span class="font-extrabold">{{ $itemStatusCounts[$status->value] ?? 0 }}</span>
                </a>
            @endforeach
        </div>

        <x-card class="mb-4">
            <form method="GET" action="{{ route('admin.claims.index') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_1fr_auto] lg:items-end" role="search">
                <input type="hidden" name="tab" value="items">
                <x-input name="q" label="Cari" icon="fa-magnifying-glass" :value="$filters['q']" maxlength="100" placeholder="Judul, seri, atau penjual" />
                <x-select name="status" label="Status" :options="$statusOptions" :selected="$filters['status']" placeholder="Semua status" />
                <x-select name="category" label="Kategori" :options="$categoryOptions" :selected="$filters['category']" placeholder="Semua kategori" />
                <x-select name="condition" label="Kondisi" :options="$conditionOptions" :selected="$filters['condition']" placeholder="Semua kondisi" />
                <div class="flex gap-2">
                    <x-button icon="fa-filter" class="flex-1 lg:flex-none">Terapkan</x-button>
                    @if ($hasItemFilters)
                        <x-button :href="route('admin.claims.index', ['tab' => 'items'])" variant="outline" icon="fa-rotate-left" title="Reset filter" aria-label="Reset filter" />
                    @endif
                </div>
            </form>
        </x-card>

        <x-card :padding="false">
            <x-slot:header>
                <div class="flex w-full items-center justify-between gap-3 px-6 pt-6">
                    <h2 class="text-lg font-bold">Seluruh Barang</h2>
                    <p class="text-xs text-muted">{{ $items->total() }} barang{{ $hasItemFilters ? ' cocok dengan filter' : '' }}</p>
                </div>
            </x-slot:header>

            @if ($items->isEmpty())
                <div class="p-6">
                    <x-empty-state icon="fa-box-open" title="Tidak ada barang" message="Tidak ada barang yang cocok dengan filter ini." />
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-geppaku text-left text-xs uppercase tracking-wide text-muted">
                            <tr>
                                <th scope="col" class="px-6 py-3">Barang</th>
                                <th scope="col" class="px-4 py-3">Kategori</th>
                                <th scope="col" class="px-4 py-3">Kondisi</th>
                                <th scope="col" class="px-4 py-3 text-right">Harga</th>
                                <th scope="col" class="px-4 py-3">Status</th>
                                <th scope="col" class="px-4 py-3">Penjual</th>
                                <th scope="col" class="px-4 py-3">Dibuat</th>
                                <th scope="col" class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($items as $item)
                                @php
                                    $detail = [
                                        'title' => $item->title,
                                        'series' => $item->series,
                                        'category' => $item->category?->name ?? '-',
                                        'condition' => $item->condition->label().' - '.$item->condition->description(),
                                        'price' => $item->formatted_price,
                                        'status' => $item->status->label(),
                                        'seller' => $item->seller?->username ?? '-',
                                        'created' => $item->created_at?->translatedFormat('d M Y H:i') ?? '-',
                                        'mystery' => $item->is_mystery ? 'Ya' : 'Tidak',
                                        'image' => $item->hasImage() ? $item->image_url : null,
                                        'url' => route('items.show', $item),
                                    ];
                                @endphp
                                <tr class="align-middle transition-colors duration-200 ease-out hover:bg-geppaku/60">
                                    <td class="px-6 py-3">
                                        <div class="flex items-center gap-3">
                                            <span class="size-12 shrink-0 overflow-hidden rounded-lg bg-geppaku">
                                                @if ($item->hasImage())
                                                    <img src="{{ $item->image_url }}" alt="" loading="lazy" class="size-full object-cover">
                                                @else
                                                    <x-placeholder-image class="size-full [&_span]:hidden [&_i]:text-lg" :icon="$item->category?->icon() ?? 'fa-box-open'" />
                                                @endif
                                            </span>
                                            <div class="min-w-0">
                                                <p class="flex items-center gap-1.5 font-semibold text-tetsukon">
                                                    <span class="line-clamp-1">{{ $item->title }}</span>
                                                    @if ($item->is_mystery)
                                                        <i class="fa-solid fa-wand-sparkles text-xs text-ai-iro" title="Item misteri" aria-label="Item misteri"></i>
                                                    @endif
                                                </p>
                                                <p class="line-clamp-1 text-xs text-muted">#{{ $item->id }} &middot; {{ $item->series }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-tetsukon">
                                        <i class="fa-solid {{ $item->category?->icon() ?? 'fa-tag' }} mr-1 text-ai-iro" aria-hidden="true"></i>{{ $item->category?->name ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3"><x-badge :value="$item->condition" /></td>
                                    <td class="whitespace-nowrap px-4 py-3 text-right font-bold text-akane-iro">{{ $item->formatted_price }}</td>
                                    <td class="px-4 py-3"><x-badge :value="$item->status" /></td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        @if ($item->seller)
                                            <a href="{{ route('sellers.show', $item->seller) }}" class="font-semibold text-ai-iro hover:underline">{{ $item->seller->username }}</a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-xs text-muted">{{ $item->created_at?->translatedFormat('d M Y') }}</td>
                                    <td class="whitespace-nowrap px-6 py-3 text-right">
                                        <div class="inline-flex gap-1">
                                            <button type="button" data-item-inspect="{{ json_encode($detail) }}"
                                                    class="inline-flex size-8 items-center justify-center rounded-lg text-ai-iro transition-all duration-200 ease-out hover:bg-ai-iro/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-ai-iro"
                                                    title="Detail cepat" aria-label="Detail cepat {{ $item->title }}">
                                                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                            </button>
                                            <a href="{{ route('items.show', $item) }}"
                                               class="inline-flex size-8 items-center justify-center rounded-lg text-tetsukon transition-all duration-200 ease-out hover:bg-geppaku focus:outline-none focus-visible:ring-2 focus-visible:ring-ai-iro"
                                               title="Buka halaman barang" aria-label="Buka halaman {{ $item->title }}">
                                                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                            </a>
                                        </div>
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
    </section>

    <dialog data-item-dialog aria-labelledby="item-dialog-title"
            class="m-auto w-[min(32rem,92vw)] overflow-hidden rounded-2xl bg-white p-0 text-shikkoku shadow-2xl backdrop:bg-shikkoku/70 backdrop:backdrop-blur-sm">
        <div class="flex items-start justify-between gap-3 bg-tetsukon px-6 py-4 text-white">
            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-wider text-geppaku/70">Detail barang</p>
                <h2 id="item-dialog-title" class="truncate text-lg font-extrabold text-white" data-item-field="title"></h2>
            </div>
            <button type="button" data-item-dialog-close class="flex size-8 shrink-0 items-center justify-center rounded-lg transition-all duration-200 ease-out hover:bg-white/10" aria-label="Tutup">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>
        <div class="grid gap-5 p-6 sm:grid-cols-[8rem_1fr]">
            <div class="aspect-square overflow-hidden rounded-xl bg-geppaku">
                <img alt="" class="size-full object-cover" hidden data-item-image>
                <x-placeholder-image class="size-full [&_i]:text-2xl" data-item-placeholder />
            </div>
            <dl class="grid grid-cols-[auto_1fr] gap-x-4 gap-y-2 text-sm">
                @foreach (['series' => 'Seri', 'category' => 'Kategori', 'condition' => 'Kondisi', 'price' => 'Harga', 'status' => 'Status', 'seller' => 'Penjual', 'mystery' => 'Misteri', 'created' => 'Dibuat'] as $field => $label)
                    <dt class="text-muted">{{ $label }}</dt>
                    <dd class="font-semibold text-tetsukon" data-item-field="{{ $field }}"></dd>
                @endforeach
            </dl>
        </div>
        <div class="flex justify-end gap-2 border-t border-line px-6 py-4">
            <x-button type="button" variant="outline" data-item-dialog-close>Tutup</x-button>
            <x-button href="#" variant="dark" icon="fa-arrow-up-right-from-square" data-item-link>Buka halaman barang</x-button>
        </div>
    </dialog>
@endsection
