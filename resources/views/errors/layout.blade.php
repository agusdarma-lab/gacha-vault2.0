<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') | {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    @vite(['resources/css/app.css'])
    @yield('head')
</head>
<body class="flex min-h-screen items-center justify-center bg-geppaku px-4 font-sans text-shikkoku antialiased">
    <main class="w-full max-w-lg text-center">
        <span class="mx-auto flex size-20 items-center justify-center rounded-3xl bg-tetsukon text-3xl text-white shadow-lg">
            <i class="fa-solid @yield('icon')" aria-hidden="true"></i>
        </span>
        <p class="mt-6 text-6xl font-extrabold text-akane-iro">@yield('code')</p>
        <h1 class="mt-2 text-2xl font-extrabold text-tetsukon">@yield('heading')</h1>
        <p class="mt-3 text-sm text-muted">@yield('message')</p>
        @yield('details')
        <div class="mt-8 flex flex-wrap justify-center gap-2">
            @hasSection('actions')
                @yield('actions')
            @else
                <x-button :href="url('/')" variant="dark" icon="fa-house">Kembali ke katalog</x-button>
            @endif
        </div>
    </main>
    @yield('scripts')
</body>
</html>
