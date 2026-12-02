@extends('layouts.app')

@section('title', 'Riwayat Gacha')

@section('content')
    <x-page-header title="Riwayat Gacha" subtitle="Semua hasil tarikanmu, lengkap dengan status klaim hadiah." icon="fa-clock-rotate-left">
        <x-button :href="route('gacha.index')" icon="fa-dice">Kembali ke altar</x-button>
    </x-page-header>

    @if ($draws->isEmpty())
        <x-empty-state icon="fa-dice" title="Belum pernah menarik gacha" message="Kumpulkan poin dari transaksi lalu coba peruntunganmu.">
            <x-button :href="route('gacha.index')" icon="fa-wand-magic-sparkles">Ke altar gacha</x-button>
        </x-empty-state>
    @else
        <x-card :padding="false">
            <ul class="divide-y divide-line">
                @foreach ($draws as $draw)
                    <li class="flex flex-col gap-4 px-6 py-5 sm:flex-row sm:items-start">
                        <span @class([
                            'flex size-12 shrink-0 items-center justify-center rounded-xl text-lg text-white',
                            'bg-akane-iro' => $draw->kind === \App\Enums\GachaRewardKind::Physical,
                            'bg-ai-iro' => $draw->kind === \App\Enums\GachaRewardKind::Wallpaper,
                            'bg-slate-400' => $draw->kind === \App\Enums\GachaRewardKind::Zonk,
                        ])>
                            <i class="fa-solid {{ $draw->kind->icon() }}" aria-hidden="true"></i>
                        </span>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-badge :value="$draw->status" />
                                <span class="text-xs text-muted">#{{ $draw->id }} &middot; {{ $draw->created_at->translatedFormat('d M Y H:i') }}</span>
                            </div>
                            <p class="mt-1 font-semibold text-tetsukon">{{ $draw->reward_name }}</p>
                            <p class="text-sm text-muted">{{ $draw->kind->label() }}</p>

                            @if ($draw->shipping_address)
                                <p class="mt-2 flex items-start gap-2 rounded-lg bg-geppaku px-3 py-2 text-xs text-tetsukon">
                                    <i class="fa-solid fa-location-dot mt-0.5" aria-hidden="true"></i>{{ $draw->shipping_address }}
                                </p>
                            @endif
                            @if ($draw->shipped_at)
                                <p class="mt-1 text-xs text-emerald-700">Dikirim {{ $draw->shipped_at->translatedFormat('d M Y H:i') }}</p>
                            @endif
                        </div>

                        <div class="sm:w-80">
                            @if ($draw->kind === \App\Enums\GachaRewardKind::Wallpaper)
                                <x-button :href="route('gacha.wallpaper', $draw)" variant="secondary" size="sm" icon="fa-download">Unduh wallpaper</x-button>
                            @elseif ($draw->kind === \App\Enums\GachaRewardKind::Physical && $draw->status === \App\Enums\GachaDrawStatus::Unclaimed)
                                <details class="group rounded-xl border border-line bg-white" @if ($errors->has('shipping_address') && old('draw_id') == $draw->id) open @endif>
                                    <summary class="flex cursor-pointer list-none items-center justify-between gap-2 px-4 py-2 text-sm font-semibold text-akane-iro">
                                        <span class="flex items-center gap-2"><i class="fa-solid fa-truck" aria-hidden="true"></i>Klaim hadiah</span>
                                        <i class="fa-solid fa-chevron-down text-xs group-open:rotate-180" aria-hidden="true"></i>
                                    </summary>
                                    <form method="POST" action="{{ route('gacha.claim', $draw) }}" class="space-y-3 border-t border-line p-4">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="draw_id" value="{{ $draw->id }}">
                                        <x-input type="textarea" name="shipping_address" id="shipping_address_{{ $draw->id }}" label="Alamat pengiriman" rows="3" maxlength="500" placeholder="Nama penerima, jalan, kota, kode pos, nomor HP" :value="old('draw_id') == $draw->id ? old('shipping_address') : null" required />
                                        <x-button size="sm" class="w-full" icon="fa-paper-plane">Kirim klaim</x-button>
                                    </form>
                                </details>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>

            @if ($draws->hasPages())
                <div class="border-t border-line px-6 py-4">{{ $draws->links() }}</div>
            @endif
        </x-card>
    @endif
@endsection
