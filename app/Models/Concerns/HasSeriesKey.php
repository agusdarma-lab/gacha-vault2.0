<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasSeriesKey
{
    public static function bootHasSeriesKey(): void
    {
        static::saving(function ($model): void {
            $model->series = Str::squish((string) $model->series);
            $model->series_key = static::normalizeSeries($model->series);
        });
    }

    public static function normalizeSeries(?string $series): string
    {
        return Str::lower(Str::squish((string) $series));
    }
}
