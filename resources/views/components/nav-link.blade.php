@props(['route', 'icon' => null])

@if (Route::has($route))
    @php($active = request()->routeIs($route))
    <a href="{{ route($route) }}"
       @if ($active) aria-current="page" @endif
       {{ $attributes->class([
           'nav-link flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold transition-all duration-200 ease-out',
           'bg-white/15 text-white' => $active,
           'text-white/80 hover:bg-white/10 hover:text-white' => ! $active,
       ]) }}>
        @if ($icon)<i class="fa-solid {{ $icon }} w-4" aria-hidden="true"></i>@endif
        <span class="nav-link-label">{{ $slot }}</span>
    </a>
@endif
