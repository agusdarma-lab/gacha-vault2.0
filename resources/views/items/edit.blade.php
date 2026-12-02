@extends('layouts.app')

@section('title', 'Ubah Barang')

@section('content')
    <x-page-header title="Ubah Barang" :subtitle="$item->title" icon="fa-pen-to-square">
        <x-button :href="route('dashboard.seller')" variant="outline" icon="fa-arrow-left">Kembali</x-button>
    </x-page-header>

    <x-card class="mx-auto max-w-3xl">
        <form method="POST" action="{{ route('items.update', $item) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PATCH')
            @include('items._form', ['item' => $item])
            <div class="flex justify-end gap-2 border-t border-line pt-5">
                <x-button :href="route('dashboard.seller')" variant="outline">Batal</x-button>
                <x-button icon="fa-floppy-disk">Simpan Perubahan</x-button>
            </div>
        </form>
    </x-card>
@endsection
