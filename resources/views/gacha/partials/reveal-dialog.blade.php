@use('App\Enums\GachaRewardKind')

@php
    $look = match ($result->kind) {
        GachaRewardKind::Physical => [
            'headline' => 'Cahaya emas memancar!',
            'flavor' => 'Altar mengakui keberuntunganmu. Hadiah fisik siap dikirim ke rumahmu.',
            'orb' => 'bg-amber-400 text-tetsukon ring-amber-200/40',
            'spark' => 'bg-amber-300',
            'rays' => true,
            'burst' => true,
        ],
        GachaRewardKind::Wallpaper => [
            'headline' => 'Gulungan lukisan terbuka!',
            'flavor' => 'Sebuah lukisan langka kini menjadi milikmu. Unduh kapan saja.',
            'orb' => 'bg-ai-iro text-white ring-sky-200/30',
            'spark' => 'bg-sky-300',
            'rays' => false,
            'burst' => true,
        ],
        GachaRewardKind::Zonk => [
            'headline' => 'Puff! Altarnya cuma batuk.',
            'flavor' => 'Roh altar sedang iseng. Kumpulkan poin lagi dan coba peruntunganmu nanti.',
            'orb' => 'bg-slate-500 text-white ring-white/10',
            'spark' => 'bg-slate-300',
            'rays' => false,
            'burst' => false,
        ],
    };

    $directions = ['rotate-0', 'rotate-45', 'rotate-90', 'rotate-135', 'rotate-180', 'rotate-[225deg]', 'rotate-[270deg]', 'rotate-[315deg]'];
@endphp

<dialog data-gacha-reveal aria-label="Hasil tarikan gacha"
        class="m-auto w-[min(24rem,90vw)] overflow-visible rounded-3xl bg-tetsukon p-0 text-white shadow-2xl backdrop:bg-shikkoku/80">
    {{-- Phase 1: the capsule rattles before it opens. --}}
    <div class="flex flex-col items-center px-8 py-12 text-center" data-gacha-capsule>
        <span class="flex size-28 items-center justify-center rounded-full bg-akane-iro text-5xl shadow-lg ring-8 ring-white/10 motion-safe:animate-capsule-rattle">
            <i class="fa-solid fa-egg" aria-hidden="true"></i>
        </span>
        <p class="mt-6 text-sm font-semibold text-geppaku/80">Kapsul terbuka...</p>
    </div>

    {{-- Phase 2: the reward. Hidden until the script opens the capsule. --}}
    <div class="hidden flex-col items-center px-8 pb-8 pt-10 text-center" data-gacha-prize>
        <div class="relative flex size-40 items-center justify-center">
            @if ($look['rays'])
                <span class="absolute inset-0 rounded-full border-4 border-dashed border-amber-300/60 motion-safe:animate-rays-spin" aria-hidden="true"></span>
                <span class="absolute inset-3 rounded-full bg-amber-300/20 motion-safe:animate-ping" aria-hidden="true"></span>
            @endif

            @if ($look['burst'])
                @foreach ($directions as $direction)
                    <span class="absolute inset-0 flex items-center justify-center {{ $direction }}" aria-hidden="true">
                        <span class="size-2.5 rounded-full {{ $look['spark'] }} opacity-0 motion-safe:animate-sparkle-burst"></span>
                    </span>
                @endforeach
            @endif

            @if ($result->kind === GachaRewardKind::Zonk)
                <span class="absolute -top-1 left-1/2 -translate-x-1/2 text-3xl text-slate-300 motion-safe:animate-smoke-puff" aria-hidden="true">
                    <i class="fa-solid fa-cloud"></i>
                </span>
            @endif

            <span @class([
                'relative flex size-24 items-center justify-center rounded-full text-4xl shadow-lg ring-8 motion-safe:animate-capsule-pop',
                $look['orb'],
            ])>
                <i @class([
                    'fa-solid',
                    $result->kind === GachaRewardKind::Zonk ? 'fa-face-dizzy motion-safe:animate-zonk-wobble' : $result->kind->icon(),
                ]) aria-hidden="true"></i>
            </span>
        </div>

        <div class="motion-safe:animate-reveal-rise">
            <p class="mt-4 text-xs font-semibold uppercase tracking-widest text-geppaku/70">{{ $result->kind->label() }}</p>
            <h2 class="mt-1 text-2xl font-extrabold text-white">{{ $result->reward_name }}</h2>
            <p class="mt-2 text-sm font-semibold text-amber-300">{{ $look['headline'] }}</p>
            <p class="mt-1 text-sm text-geppaku/80">{{ $look['flavor'] }}</p>

            <div class="mt-6 flex flex-wrap justify-center gap-3">
                @if ($result->kind === GachaRewardKind::Wallpaper)
                    <x-button :href="route('gacha.wallpaper', $result)" variant="secondary" icon="fa-download">Unduh</x-button>
                @elseif ($result->kind === GachaRewardKind::Physical)
                    <x-button :href="route('gacha.history')" icon="fa-truck">Klaim hadiah</x-button>
                @endif

                <form method="dialog">
                    <x-button variant="outline" icon="fa-check" data-gacha-close>Lanjut</x-button>
                </form>
            </div>
        </div>
    </div>
</dialog>
