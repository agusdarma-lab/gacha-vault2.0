<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    public const CACHE_KEY = 'categories.options';

    public $timestamps = false;

    protected $fillable = ['name'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * Every category as plain arrays (id, name, icon), cached for an hour.
     * Plain arrays, not models: the cache refuses to unserialize PHP classes
     * (cache.serializable_classes is false).
     *
     * @return list<array{id: int, name: string, icon: string}>
     */
    public static function cachedOptions(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addHour(), fn (): array => static::query()
            ->orderBy('id')
            ->get(['id', 'name'])
            ->map(fn (self $category): array => [
                'id' => $category->id,
                'name' => $category->name,
                'icon' => $category->icon(),
            ])
            ->all());
    }

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function icon(): string
    {
        return match ($this->name) {
            'Action Figure' => 'fa-robot',
            'Acrylic & Keychain' => 'fa-key',
            'Plushies' => 'fa-paw',
            'Media Cetak & Artbook' => 'fa-book-open',
            'Kartu / TCG' => 'fa-layer-group',
            'Pin Kaleng / Badge' => 'fa-certificate',
            default => 'fa-box-open',
        };
    }
}
