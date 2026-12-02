@extends('layouts.app')

@section('title', 'Pajang Barang')

@section('content')
    <x-page-header title="Pajang Barang Baru" subtitle="Isi detail koleksimu agar mudah ditemukan petualang lain." icon="fa-plus">
        <x-button :href="route('dashboard.seller')" variant="outline" icon="fa-arrow-left">Kembali</x-button>
    </x-page-header>

    <x-card class="mx-auto max-w-3xl">
        <form method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @include('items._form')
            <div class="flex justify-end gap-2 border-t border-line pt-5">
                <x-button :href="route('dashboard.seller')" variant="outline">Batal</x-button>
                <x-button icon="fa-floppy-disk">Pajang Sekarang</x-button>
            </div>
        </form>
    </x-card>
@endsection
