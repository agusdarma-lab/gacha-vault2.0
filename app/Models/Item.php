<?php

namespace App\Models;

use App\Enums\ItemCondition;
use App\Enums\ItemStatus;
use App\Models\Concerns\HasSeriesKey;
use App\Support\Money;
use Database\Factories\ItemFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Item extends Model
{
    /** @use HasFactory<ItemFactory> */
    use HasFactory, HasSeriesKey, SoftDeletes;

    public const PLACEHOLDER_IMAGE = 'images/item-placeholder.svg';

    protected $fillable = [
        'category_id',
        'title',
        'series',
        'price',
        'condition',
        'image_path',
        'is_mystery',
    ];

    protected $attributes = [
        'status' => 'available',
        'is_mystery' => false,
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'condition' => ItemCondition::class,
            'status' => ItemStatus::class,
            'is_mystery' => 'boolean',
        ];
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', ItemStatus::Available);
    }

    public function hasImage(): bool
    {
        return filled($this->image_path);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn (): string => $this->hasImage()
            ? Storage::disk('public')->url($this->image_path)
            : asset(self::PLACEHOLDER_IMAGE));
    }

    protected function formattedPrice(): Attribute
    {
        return Attribute::get(fn (): string => Money::format((int) $this->price));
    }
}
