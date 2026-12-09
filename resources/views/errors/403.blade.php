@extends('errors.layout')

@php
    // Where to send the visitor: the page they came from when it belongs to this
    // app and is not the forbidden page itself, otherwise the catalog.
    $homeUrl = Route::has('home') ? route('home') : url('/');
    $previous = url()->previous();
    $isSafePrevious = $previous
        && parse_url($previous, PHP_URL_HOST) === request()->getHost()
        && $previous !== request()->fullUrl()
        && $previous !== request()->url()
        && rtrim($previous, '/') !== rtrim($homeUrl, '/');

    $redirectUrl = $isSafePrevious ? $previous : $homeUrl;
    $redirectLabel = $isSafePrevious ? 'halaman sebelumnya' : 'katalog';
    $redirectSeconds = 10;

    // Show a custom reason (e.g. Response::deny('...') or abort(403, '...')),
    // but not the framework's default English messages.
    $reason = isset($exception) ? trim((string) $exception->getMessage()) : '';
    $defaults = ['', 'Forbidden', 'This action is unauthorized.'];
@endphp

@section('code', '403')
@section('icon', 'fa-lock')
@section('heading', 'Gerbang ini terkunci')
@section('message')
    @if (! in_array($reason, $defaults, true))
        {{ $reason }}
    @else
        Kamu tidak punya izin untuk memasuki area ini. Kembalilah dan lanjutkan petualanganmu di jalur lain.
    @endif
@endsection

@section('head')
    <noscript><meta http-equiv="refresh" content="{{ $redirectSeconds }};url={{ $redirectUrl }}"></noscript>
@endsection

@section('details')
    <div class="mx-auto mt-6 max-w-sm rounded-2xl border border-line bg-white px-5 py-4 text-sm shadow-sm"
         data-redirect data-redirect-target="{{ $redirectUrl }}" data-redirect-seconds="{{ $redirectSeconds }}">
        <p class="flex items-center justify-center gap-2 text-tetsukon" aria-live="polite">
            <i class="fa-solid fa-route text-ai-iro" aria-hidden="true"></i>
            <span data-redirect-message>
                Kamu akan diarahkan ke {{ $redirectLabel }} dalam
                <span class="font-extrabold text-akane-iro" data-redirect-count>{{ $redirectSeconds }}</span> detik.
            </span>
        </p>
        <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-geppaku" aria-hidden="true">
            <div class="h-full w-full origin-left rounded-full bg-akane-iro" data-redirect-bar></div>
        </div>
        <button type="button" class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-muted transition-all duration-200 ease-out hover:text-tetsukon" data-redirect-cancel>
            <i class="fa-solid fa-circle-pause" aria-hidden="true"></i>Tetap di halaman ini
        </button>
    </div>
@endsection

@section('actions')
    <x-button :href="$redirectUrl" variant="dark" :icon="$isSafePrevious ? 'fa-arrow-left' : 'fa-house'">
        {{ $isSafePrevious ? 'Kembali sekarang' : 'Ke katalog sekarang' }}
    </x-button>
    @if ($isSafePrevious)
        <x-button :href="$homeUrl" variant="outline" icon="fa-house">Ke katalog</x-button>
    @endif
    @guest
        @if (Route::has('login'))
            <x-button :href="route('login')" variant="outline" icon="fa-right-to-bracket">Masuk</x-button>
        @endif
    @endguest
@endsection

@section('scripts')
    <script>
        (() => {
            const box = document.querySelector('[data-redirect]');
            if (!box) return;

            const target = box.dataset.redirectTarget;
            const total = Number(box.dataset.redirectSeconds) || 10;
            const count = box.querySelector('[data-redirect-count]');
            const bar = box.querySelector('[data-redirect-bar]');
            const message = box.querySelector('[data-redirect-message]');
            const cancel = box.querySelector('[data-redirect-cancel]');
            let left = total;

            bar.style.transition = `transform ${total}s linear`;
            requestAnimationFrame(() => requestAnimationFrame(() => { bar.style.transform = 'scaleX(0)'; }));

            const timer = setInterval(() => {
                left -= 1;
                count.textContent = String(Math.max(left, 0));
                if (left <= 0) {
                    clearInterval(timer);
                    window.location.replace(target);
                }
            }, 1000);

            cancel.addEventListener('click', () => {
                clearInterval(timer);
                const width = bar.getBoundingClientRect().width / bar.parentElement.getBoundingClientRect().width;
                bar.style.transition = 'none';
                bar.style.transform = `scaleX(${width})`;
                message.textContent = 'Pengalihan otomatis dibatalkan. Gunakan tombol di bawah untuk melanjutkan.';
                cancel.remove();
            });
        })();
    </script>
@endsection
