<?php

namespace App\Services;

use App\Enums\ItemStatus;
use App\Exceptions\DomainException;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ItemService
{
    private const DIRECTORY = 'items';

    private const DISK = 'public';

    public function create(User $seller, array $data, ?UploadedFile $image): Item
    {
        $path = $image?->store(self::DIRECTORY, self::DISK);

        try {
            $item = $seller->items()->make($data);
            $item->image_path = $path ?: null;
            $item->save();
        } catch (Throwable $e) {
            $this->deleteFile($path);
            throw $e;
        }

        return $item;
    }

    public function update(Item $item, array $data, ?UploadedFile $image, bool $removeImage): Item
    {
        $newPath = $image?->store(self::DIRECTORY, self::DISK);

        try {
            $oldPath = DB::transaction(function () use ($item, $data, $newPath, $removeImage): ?string {
                $locked = Item::query()->whereKey($item->getKey())->lockForUpdate()->firstOrFail();
                $this->assertEditable($locked);

                $oldPath = $locked->image_path;
                $locked->fill($data);

                if ($newPath) {
                    $locked->image_path = $newPath;
                } elseif ($removeImage) {
                    $locked->image_path = null;
                }

                $locked->save();
                $item->setRawAttributes($locked->getAttributes(), true);

                return $oldPath !== $locked->image_path ? $oldPath : null;
            });
        } catch (Throwable $e) {
            $this->deleteFile($newPath);
            throw $e;
        }

        $this->deleteFile($oldPath);

        return $item;
    }

    public function delete(Item $item): void
    {
        DB::transaction(function () use ($item): void {
            $locked = Item::query()->whereKey($item->getKey())->lockForUpdate()->firstOrFail();
            $this->assertEditable($locked);
            $locked->delete();
        });
    }

    private function assertEditable(Item $item): void
    {
        if ($item->status !== ItemStatus::Available) {
            throw new DomainException('Barang yang sedang dipesan atau sudah terjual tidak bisa diubah atau dihapus.');
        }
    }

    private function deleteFile(?string $path): void
    {
        if ($path && Storage::disk(self::DISK)->exists($path)) {
            Storage::disk(self::DISK)->delete($path);
        }
    }
}
