<?php

namespace App\Models;

use App\Enums\GachaDrawStatus;
use App\Enums\GachaRewardKind;
use Database\Factories\GachaDrawFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GachaDraw extends Model
{
    /** @use HasFactory<GachaDrawFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'gacha_reward_id',
        'reward_name',
        'kind',
        'download_url',
        'status',
    ];

    protected $hidden = [
        'download_url',
    ];

    protected function casts(): array
    {
        return [
            'kind' => GachaRewardKind::class,
            'status' => GachaDrawStatus::class,
            'claimed_at' => 'datetime',
            'shipped_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reward(): BelongsTo
    {
        return $this->belongsTo(GachaReward::class, 'gacha_reward_id');
    }
}
