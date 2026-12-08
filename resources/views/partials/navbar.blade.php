@php
    $homeUrl = Route::has('home') ? route('home') : url('/');
    $user = auth()->user();
@endphp

<header class="sticky top-0 z-40 bg-tetsukon text-white shadow-md">
    <nav class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8" aria-label="Navigasi utama">
        <a href="{{ $homeUrl }}" class="flex items-center gap-2 text-lg font-extrabold tracking-tight">
            <span class="flex size-9 items-center justify-center rounded-lg bg-akane-iro"><i class="fa-solid fa-dice-d20" aria-hidden="true"></i></span>
            <span>Gacha<span class="text-akane-iro">Vault</span></span>
        </a>

        <div class="hidden items-center gap-1 md:flex">
            <x-nav-link route="home" icon="fa-store">Katalog</x-nav-link>
            <x-nav-link route="gacha.index" icon="fa-dice">Gacha</x-nav-link>
            @auth
                <x-nav-link route="dashboard.buyer" icon="fa-bag-shopping">Pesanan Saya</x-nav-link>
                <x-nav-link route="dashboard.seller" icon="fa-shop">Lapak Saya</x-nav-link>
                @if ($user->isAdmin())
                    <x-nav-link route="admin.claims.index" icon="fa-shield-halved">Admin</x-nav-link>
                @endif
            @endauth
        </div>

        <div class="hidden items-center gap-3 md:flex">
            @auth
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-sm font-semibold" title="Poin gacha kamu">
                    <i class="fa-solid fa-coins text-amber-300" aria-hidden="true"></i>
                    {{ number_format($user->gacha_points, 0, ',', '.') }} poin
                </span>
                @if (Route::has('sellers.show'))
                    <a href="{{ route('sellers.show', $user) }}" class="inline-flex items-center gap-2 text-sm font-semibold transition-all duration-200 ease-out hover:text-geppaku/80">
                        <i class="fa-solid fa-circle-user" aria-hidden="true"></i>{{ $user->username }}
                    </a>
                @else
                    <span class="inline-flex items-center gap-2 text-sm font-semibold"><i class="fa-solid fa-circle-user" aria-hidden="true"></i>{{ $user->username }}</span>
                @endif
                @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}" data-logout-form>
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-white/80 transition-all duration-200 ease-out hover:bg-white/10 hover:text-white">
                            <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>Keluar
                        </button>
                    </form>
                @endif
            @else
                <x-nav-link route="login" icon="fa-right-to-bracket">Masuk</x-nav-link>
                @if (Route::has('register'))
                    <x-button :href="route('register')" size="sm" icon="fa-user-plus">Daftar</x-button>
                @endif
            @endauth
        </div>

        <div class="relative md:hidden" data-mobile-nav>
            <button type="button" class="nav-toggle relative flex size-10 items-center justify-center rounded-lg transition-all duration-200 ease-out hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/40"
                    aria-label="Buka menu" aria-expanded="false" aria-controls="mobile-menu"
                    data-label-open="Buka menu" data-label-close="Tutup menu" data-mobile-nav-toggle>
                <span class="nav-toggle-icon nav-toggle-bars" aria-hidden="true"><i class="fa-solid fa-bars text-xl"></i></span>
                <span class="nav-toggle-icon nav-toggle-close" aria-hidden="true"><i class="fa-solid fa-xmark text-xl"></i></span>
            </button>
            <div id="mobile-menu" class="mobile-menu absolute right-0 mt-3 flex w-64 flex-col gap-1 rounded-xl bg-tetsukon p-3 shadow-xl ring-1 ring-white/10" data-mobile-nav-panel>
                @auth
                    <span class="mb-2 inline-flex items-center gap-2 rounded-lg bg-white/10 px-3 py-2 text-sm font-semibold">
                        <i class="fa-solid fa-coins text-amber-300" aria-hidden="true"></i>
                        {{ number_format($user->gacha_points, 0, ',', '.') }} poin
                    </span>
                @endauth
                <x-nav-link route="home" icon="fa-store">Katalog</x-nav-link>
                <x-nav-link route="gacha.index" icon="fa-dice">Gacha</x-nav-link>
                @auth
                    <x-nav-link route="dashboard.buyer" icon="fa-bag-shopping">Pesanan Saya</x-nav-link>
                    <x-nav-link route="dashboard.seller" icon="fa-shop">Lapak Saya</x-nav-link>
                    <x-nav-link route="gacha.history" icon="fa-clock-rotate-left">Riwayat Gacha</x-nav-link>
                    @if ($user->isAdmin())
                        <x-nav-link route="admin.claims.index" icon="fa-shield-halved">Admin</x-nav-link>
                    @endif
                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}" data-logout-form>
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm font-semibold text-white/80 transition-all duration-200 ease-out hover:bg-white/10 hover:text-white">
                                <i class="fa-solid fa-right-from-bracket w-4" aria-hidden="true"></i>Keluar
                            </button>
                        </form>
                    @endif
                @else
                    <x-nav-link route="login" icon="fa-right-to-bracket">Masuk</x-nav-link>
                    <x-nav-link route="register" icon="fa-user-plus">Daftar</x-nav-link>
                @endauth
            </div>
        </div>
    </nav>
</header>
