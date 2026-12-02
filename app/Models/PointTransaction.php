<?php

namespace App\Models;

use App\Enums\PointReason;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PointTransaction extends Model
{
    protected $fillable = [
        'user_id',
        'amount',
        'reason',
        'order_id',
        'gacha_draw_id',
        'balance_after',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'reason' => PointReason::class,
            'balance_after' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function gachaDraw(): BelongsTo
    {
        return $this->belongsTo(GachaDraw::class);
    }
}
