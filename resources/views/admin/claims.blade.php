@extends('layouts.app')

@section('title', 'Admin Klaim')

@section('content')
    <x-page-header title="Markas Admin" subtitle="Ringkasan guild dan antrean pengiriman hadiah gacha fisik." icon="fa-shield-halved" />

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
@endsection
