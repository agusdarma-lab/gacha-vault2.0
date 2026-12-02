@extends('layouts.app')

@section('title', 'Altar Gacha')

@section('content')
    @php
        $balance = $user?->gacha_points ?? 0;
        $canDraw = $user && $balance >= $cost;
    @endphp

    <x-page-header title="Altar Gacha" subtitle="Tukarkan poin petualanganmu dan uji keberuntungan di altar kuno." icon="fa-dice">
        @auth
            <x-button :href="route('gacha.history')" variant="outline" icon="fa-clock-rotate-left">Riwayat gacha</x-button>
        @endauth
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <section class="overflow-hidden rounded-3xl bg-tetsukon px-6 py-10 text-center text-white shadow-lg sm:px-10">
                <span class="mx-auto flex size-24 items-center justify-center rounded-full bg-akane-iro text-5xl shadow-lg ring-8 ring-white/10 motion-safe:animate-altar-float">
                    <i class="fa-solid fa-dice-d20" aria-hidden="true"></i>
                </span>
                <h2 class="mt-6 text-2xl font-extrabold text-white">Satu tarikan, satu takdir</h2>
                <p class="mt-2 text-sm text-geppaku/80">Biaya per tarikan: <span class="font-bold text-white">{{ number_format($cost, 0, ',', '.') }} poin</span></p>

                @auth
                    <p class="mt-4 inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm font-semibold">
                        <i class="fa-solid fa-coins text-amber-300" aria-hidden="true"></i>Saldo kamu: {{ number_format($balance, 0, ',', '.') }} poin
                    </p>

                    <form method="POST" action="{{ route('gacha.draw') }}" class="mt-6" data-gacha-form>
                        @csrf
                        <x-button size="lg" icon="fa-wand-magic-sparkles" :disabled="! $canDraw">Tarik Gacha</x-button>
                    </form>

                    @unless ($canDraw)
                        <p class="mt-3 text-xs text-geppaku/80">
                            Kurang {{ number_format($cost - $balance, 0, ',', '.') }} poin lagi. Selesaikan transaksi untuk mengumpulkan poin.
                        </p>
                    @endunless
                @else
                    <div class="mt-6">
                        <x-button :href="route('login')" size="lg" icon="fa-right-to-bracket">Masuk untuk menarik</x-button>
                    </div>
                @endauth
            </section>

            @if ($result)
                <x-card>
                    <div class="flex flex-col items-center gap-4 text-center sm:flex-row sm:text-left">
                        <span @class([
                            'flex size-16 shrink-0 items-center justify-center rounded-2xl text-2xl text-white',
                            'bg-akane-iro' => $result->kind === \App\Enums\GachaRewardKind::Physical,
                            'bg-ai-iro' => $result->kind === \App\Enums\GachaRewardKind::Wallpaper,
                            'bg-slate-400' => $result->kind === \App\Enums\GachaRewardKind::Zonk,
                        ])>
                            <i class="fa-solid {{ $result->kind->icon() }}" aria-hidden="true"></i>
                        </span>
                        <div class="flex-1">
                            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Hasil tarikan terakhir</p>
                            <h3 class="text-xl font-extrabold">{{ $result->reward_name }}</h3>
                            <p class="text-sm text-muted">{{ $result->kind->label() }}</p>
                        </div>
                        @if ($result->kind === \App\Enums\GachaRewardKind::Wallpaper)
                            <x-button :href="route('gacha.wallpaper', $result)" variant="secondary" icon="fa-download">Unduh</x-button>
                        @elseif ($result->kind === \App\Enums\GachaRewardKind::Physical)
                            <x-button :href="route('gacha.history')" icon="fa-truck">Klaim hadiah</x-button>
                        @endif
                    </div>
                </x-card>
            @endif
        </div>

        <x-card>
            <x-slot:header>
                <h2 class="text-lg font-bold">Peluang Hadiah</h2>
                <i class="fa-solid fa-percent text-ai-iro" aria-hidden="true"></i>
            </x-slot:header>

            @if ($rates->isEmpty())
                <p class="text-sm text-muted">Altar sedang ditutup. Belum ada hadiah aktif.</p>
            @else
                <ul class="space-y-4">
                    @foreach ($rates as $rate)
                        <li class="flex items-center gap-3">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-geppaku text-tetsukon">
                                <i class="fa-solid {{ $rate['reward']->kind->icon() }}" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-tetsukon">{{ $rate['reward']->name }}</p>
                                <p class="text-xs text-muted">{{ $rate['reward']->kind->label() }}</p>
                            </div>
                            <span class="text-sm font-extrabold text-akane-iro">{{ number_format($rate['percentage'], 1, ',', '.') }}%</span>
                        </li>
                    @endforeach
                </ul>
            @endif

            <x-slot:footer>
                <p class="text-xs text-muted">Peluang dihitung langsung dari bobot hadiah aktif. Hadiah fisik dikirim admin setelah kamu mengisi alamat.</p>
            </x-slot:footer>
        </x-card>
    </div>

    @auth
        @include('gacha.partials.charge-dialog')

        @if ($result)
            @include('gacha.partials.reveal-dialog', ['result' => $result])
        @endif
    @endauth
@endsection
