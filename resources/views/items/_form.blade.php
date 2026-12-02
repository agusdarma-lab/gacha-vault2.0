@php($item ??= null)

<div class="grid gap-5 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <x-input name="title" label="Judul barang" :value="$item?->title" maxlength="150" placeholder="Contoh: Nendoroid Gojo Satoru" required />
    </div>
    <x-input name="series" label="Seri / franchise" :value="$item?->series" maxlength="100" placeholder="Contoh: Jujutsu Kaisen" hint="Dipakai untuk mencocokkan wishlist pembeli." required />
    <x-select name="category_id" label="Kategori" :options="$categories" :selected="$item?->category_id" placeholder="Pilih kategori" required />
    <x-input name="price" type="number" label="Harga (Rp)" :value="$item?->price" min="1000" step="1" icon="fa-tag" hint="Minimal Rp 1.000. Transaksi dari Rp 100.000 memberi poin gacha." required />
    <x-select name="condition" label="Kondisi" :options="$conditions" :selected="$item?->condition" placeholder="Pilih kondisi" required />

    <div class="sm:col-span-2 space-y-1.5">
        <label for="image" class="block text-sm font-semibold text-tetsukon">Foto barang</label>
        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
               @error('image') aria-invalid="true" aria-describedby="image-error" @enderror
               class="block w-full cursor-pointer rounded-lg border border-line bg-white text-sm text-muted file:mr-4 file:cursor-pointer file:border-0 file:bg-tetsukon file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-tetsukon/90">
        @error('image')
            <p id="image-error" class="text-xs font-medium text-akane-iro">{{ $message }}</p>
        @else
            <p class="text-xs text-muted">JPG, PNG, atau WEBP, maksimal 2 MB. Kosongkan untuk memakai gambar bawaan.</p>
        @enderror
    </div>

    @if ($item?->hasImage())
        <div class="sm:col-span-2 flex items-center gap-4 rounded-xl border border-line bg-geppaku p-3">
            <img src="{{ $item->image_url }}" alt="Foto saat ini" class="size-16 rounded-lg object-cover">
            <label class="flex items-center gap-2 text-sm text-tetsukon">
                <input type="checkbox" name="remove_image" value="1" class="size-4 rounded border-line text-akane-iro focus:ring-akane-iro" @checked(old('remove_image'))>
                Hapus foto saat ini
            </label>
        </div>
    @endif

    <label class="sm:col-span-2 flex items-start gap-3 rounded-xl border border-line bg-white p-4">
        <input type="checkbox" name="is_mystery" value="1" class="mt-0.5 size-4 rounded border-line text-ai-iro focus:ring-ai-iro" @checked(old('is_mystery', $item?->is_mystery))>
        <span>
            <span class="flex items-center gap-2 text-sm font-semibold text-tetsukon"><i class="fa-solid fa-wand-sparkles" aria-hidden="true"></i>Jadikan barang misteri</span>
            <span class="mt-0.5 block text-xs text-muted">Foto akan diburamkan di katalog sampai pembeli menerimanya.</span>
        </span>
    </label>
</div>
