<?php

namespace App\Enums;

enum ItemStatus: string
{
    case Available = 'available';
    case Booked = 'booked';
    case Sold = 'sold';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Tersedia',
            self::Booked => 'Dipesan',
            self::Sold => 'Terjual',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Available => 'success',
            self::Booked => 'warning',
            self::Sold => 'neutral',
        };
    }
}
