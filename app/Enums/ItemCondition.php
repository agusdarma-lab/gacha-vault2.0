<?php

namespace App\Enums;

enum ItemCondition: string
{
    case MIB = 'MIB';
    case BIB = 'BIB';
    case Loose = 'Loose';

    public function label(): string
    {
        return $this->value;
    }

    public function description(): string
    {
        return match ($this) {
            self::MIB => 'Mint in Box, segel utuh',
            self::BIB => 'Box in Box, pernah dibuka',
            self::Loose => 'Tanpa box',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::MIB => 'success',
            self::BIB => 'info',
            self::Loose => 'neutral',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case) => [$case->value => $case->value.' - '.$case->description()])
            ->all();
    }
}
