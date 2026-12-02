<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public const NAMES = [
        1 => 'Action Figure',
        2 => 'Acrylic & Keychain',
        3 => 'Plushies',
        4 => 'Media Cetak & Artbook',
        5 => 'Kartu / TCG',
        6 => 'Pin Kaleng / Badge',
    ];

    public function run(): void
    {
        foreach (self::NAMES as $id => $name) {
            Category::query()->updateOrCreate(['id' => $id], ['name' => $name]);
        }
    }
}
