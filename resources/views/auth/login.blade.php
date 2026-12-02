@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <div class="mx-auto max-w-md">
        <x-card>
            <div class="mb-6 text-center">
                <span class="mx-auto flex size-12 items-center justify-center rounded-xl bg-tetsukon text-xl text-white">
                    <i class="fa-solid fa-door-open" aria-hidden="true"></i>
                </span>
                <h1 class="mt-4 text-2xl font-extrabold">Masuk ke Guild</h1>
                <p class="mt-1 text-sm text-muted">Lanjutkan perburuan koleksi impianmu.</p>
            </div>

            <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                @csrf
                <x-input name="username" label="Username" icon="fa-user" autocomplete="username" required autofocus />
                <x-input name="password" type="password" label="Kata sandi" icon="fa-lock" autocomplete="current-password" required />

                <label class="flex items-center gap-2 text-sm text-muted">
                    <input type="checkbox" name="remember" value="1" class="size-4 rounded border-line text-ai-iro focus:ring-ai-iro" @checked(old('remember'))>
                    Ingat saya
                </label>

                <x-button class="w-full" icon="fa-right-to-bracket">Masuk</x-button>
            </form>

            <x-slot:footer>
                <p class="text-center text-sm text-muted">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-semibold text-ai-iro hover:underline">Daftar sekarang</a>
                </p>
            </x-slot:footer>
        </x-card>
    </div>
@endsection
