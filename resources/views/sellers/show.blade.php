@extends('layouts.app')

@section('title', 'Profil '.$seller->username)

@section('content')
    <x-card class="mb-8">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <span class="flex size-16 items-center justify-center rounded-2xl bg-tetsukon text-2xl font-extrabold uppercase text-white">
                    {{ Str::substr($seller->username, 0, 1) }}
                </span>
                <div>
                    <h1 class="flex flex-wrap items-center gap-2 text-2xl font-extrabold">
                        {{ $seller->username }}
                        @if ($seller->isAdmin())
                            <x-badge tone="primary" icon="fa-shield-halved">Admin</x-badge>
                        @endif
                    </h1>
                    <p class="mt-1 flex items-center gap-2 text-sm text-muted">
                        <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>Bergabung sejak {{ $seller->created_at->translatedFormat('F Y') }}
                    </p>
                </div>
            </div>

            <dl class="grid grid-cols-2 gap-3 sm:flex sm:gap-4">
                <div class="rounded-xl bg-geppaku px-4 py-3 text-center">
                    <dt class="text-xs text-muted">Barang tersedia</dt>
                    <dd class="text-xl font-extrabold text-tetsukon">{{ $items->total() }}</dd>
                </div>
                <div class="rounded-xl bg-geppaku px-4 py-3 text-center">
                    <dt class="text-xs text-muted">Penjualan selesai</dt>
                    <dd class="text-xl font-extrabold text-tetsukon">{{ $completedSales }}</dd>
                </div>
                @if ($isOwner)
                    <div class="col-span-2 rounded-xl bg-tetsukon px-4 py-3 text-center text-white sm:col-span-1">
                        <dt class="text-xs text-geppaku/70">Poin gacha kamu</dt>
                        <dd class="flex items-center justify-center gap-2 text-xl font-extrabold">
                            <i class="fa-solid fa-coins text-amber-300" aria-hidden="true"></i>{{ number_format($seller->gacha_points, 0, ',', '.') }}
                        </dd>
                    </div>
                @endif
            </dl>
        </div>
    </x-card>

    @if ($match)
        <x-match-meter class="mb-8" :matched="$match['matched']" :total="$match['total']" :percentage="$match['percentage']" :seller="$seller->username"
                       :in-items="$match['in_items']" :in-wishlist="$match['in_wishlist']" />
    @endif

    <x-page-header :title="$isOwner ? 'Etalase Kamu' : 'Etalase '.$seller->username" subtitle="Barang yang masih tersedia untuk dibeli." icon="fa-store">
        @if ($isOwner && Route::has('dashboard.seller'))
            <x-button :href="route('dashboard.seller')" variant="secondary" icon="fa-shop">Kelola lapak</x-button>
        @endif
    </x-page-header>

    @if ($items->isEmpty())
        <x-empty-state icon="fa-box-open" title="Etalase masih kosong" message="Belum ada barang yang tersedia dari penjual ini." />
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
