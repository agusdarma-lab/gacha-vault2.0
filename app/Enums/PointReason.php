<?php

namespace App\Enums;

enum PointReason: string
{
    case RegistrationBonus = 'registration_bonus';
    case OrderCompleted = 'order_completed';
    case GachaDraw = 'gacha_draw';
    case AdminAdjustment = 'admin_adjustment';

    public function label(): string
    {
        return match ($this) {
            self::RegistrationBonus => 'Bonus Pendaftaran',
            self::OrderCompleted => 'Transaksi Selesai',
            self::GachaDraw => 'Tarikan Gacha',
            self::AdminAdjustment => 'Penyesuaian Admin',
        };
    }
}
