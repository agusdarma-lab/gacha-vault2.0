<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['name'];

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
