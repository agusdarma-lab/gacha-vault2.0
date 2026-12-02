<?php

namespace App\Enums;

enum GachaRewardKind: string
{
    case Physical = 'physical';
    case Wallpaper = 'wallpaper';
    case Zonk = 'zonk';

    public function label(): string
    {
        return match ($this) {
            self::Physical => 'Hadiah Fisik',
            self::Wallpaper => 'Wallpaper Digital',
            self::Zonk => 'Zonk',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Physical => 'fa-gift',
            self::Wallpaper => 'fa-image',
            self::Zonk => 'fa-ghost',
        };
    }
}
