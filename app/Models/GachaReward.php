<?php

namespace App\Models;

use App\Enums\GachaRewardKind;
use Database\Factories\GachaRewardFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GachaReward extends Model
{
    /** @use HasFactory<GachaRewardFactory> */
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'name',
        'kind',
        'weight',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'kind' => GachaRewardKind::class,
            'weight' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function draws(): HasMany
    {
        return $this->hasMany(GachaDraw::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->where('weight', '>', 0);
    }
}
