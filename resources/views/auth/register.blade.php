@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
    <div class="mx-auto max-w-md">
        <x-card>
            <div class="mb-6 text-center">
                <span class="mx-auto flex size-12 items-center justify-center rounded-xl bg-akane-iro text-xl text-white">
                    <i class="fa-solid fa-scroll" aria-hidden="true"></i>
                </span>
                <h1 class="mt-4 text-2xl font-extrabold">Daftar Petualang Baru</h1>
                <p class="mt-1 text-sm text-muted">Dapatkan {{ config('gacha.start_points') }} poin bekal untuk memulai petualangan.</p>
            </div>

            <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                @csrf
                <x-input name="username" label="Username" icon="fa-user" autocomplete="username" hint="4-50 karakter: huruf, angka, - dan _." minlength="4" maxlength="50" required autofocus />
                <x-input name="password" type="password" label="Kata sandi" icon="fa-lock" autocomplete="new-password" hint="Minimal 8 karakter." minlength="8" required />
                <x-input name="password_confirmation" type="password" label="Ulangi kata sandi" icon="fa-lock" autocomplete="new-password" minlength="8" required />

                <x-button class="w-full" icon="fa-user-plus">Buat Akun</x-button>
            </form>

            <x-slot:footer>
                <p class="text-center text-sm text-muted">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-ai-iro hover:underline">Masuk di sini</a>
                </p>
            </x-slot:footer>
        </x-card>
    </div>
@endsection
