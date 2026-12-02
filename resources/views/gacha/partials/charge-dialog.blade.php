@php
    $lines = [
        'Menyalakan lingkaran sihir...',
        'Roh altar sedang memilih takdirmu...',
        'Kapsul mulai bergetar...',
        'Sedikit lagi, tahan napas...',
    ];
@endphp

<dialog data-gacha-charge data-lines="{{ json_encode($lines) }}" aria-label="Altar sedang memproses tarikan"
        class="m-auto w-[min(22rem,90vw)] overflow-visible rounded-3xl bg-tetsukon p-0 text-white shadow-2xl backdrop:bg-shikkoku/80">
    <div class="flex flex-col items-center px-8 py-10 text-center">
        <div class="relative flex size-40 items-center justify-center">
            <span class="absolute inset-4 rounded-full bg-akane-iro/30 motion-safe:animate-ping" aria-hidden="true"></span>

            <span class="absolute inset-0 motion-safe:animate-altar-orbit" aria-hidden="true">
                <i class="fa-solid fa-star absolute left-1/2 top-0 -translate-x-1/2 text-sm text-amber-300"></i>
                <i class="fa-solid fa-star absolute bottom-3 left-3 text-xs text-sky-300"></i>
                <i class="fa-solid fa-star absolute bottom-3 right-3 text-xs text-rose-300"></i>
            </span>

            <span class="relative flex size-24 items-center justify-center rounded-full bg-akane-iro text-5xl shadow-lg ring-8 ring-white/10 motion-safe:animate-altar-shake">
                <i class="fa-solid fa-dice-d20" aria-hidden="true"></i>
            </span>
        </div>

        <p class="mt-6 text-lg font-extrabold text-white">Altar bergetar!</p>
        <p class="mt-1 min-h-5 text-sm text-geppaku/80" data-gacha-message aria-live="polite">{{ $lines[0] }}</p>

        <div class="mt-5 flex gap-2" aria-hidden="true">
            <span class="size-2 rounded-full bg-amber-300 motion-safe:animate-bounce"></span>
            <span class="size-2 rounded-full bg-amber-300 motion-safe:animate-bounce [animation-delay:150ms]"></span>
            <span class="size-2 rounded-full bg-amber-300 motion-safe:animate-bounce [animation-delay:300ms]"></span>
        </div>
    </div>
</dialog>
