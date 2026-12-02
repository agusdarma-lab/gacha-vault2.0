<?php

namespace App\Enums;

enum GachaDrawStatus: string
{
    case None = 'none';
    case Unclaimed = 'unclaimed';
    case Claimed = 'claimed';
    case Shipped = 'shipped';

    public function label(): string
    {
        return match ($this) {
            self::None => 'Tanpa Hadiah',
            self::Unclaimed => 'Belum Diklaim',
            self::Claimed => 'Menunggu Pengiriman',
            self::Shipped => 'Dikirim',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::None => 'neutral',
            self::Unclaimed => 'warning',
            self::Claimed => 'info',
            self::Shipped => 'success',
        };
    }
}
