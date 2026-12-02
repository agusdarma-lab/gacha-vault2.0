<?php

namespace Database\Seeders;

use App\Enums\GachaRewardKind;
use App\Models\GachaReward;
use App\Models\GachaWallpaper;
use Illuminate\Database\Seeder;

class GachaSeeder extends Seeder
{
    public function run(): void
    {
        $rewards = [
            ['name' => 'Nendoroid Eksklusif', 'kind' => GachaRewardKind::Physical, 'weight' => 5],
            ['name' => 'Gantungan Kunci Akrilik', 'kind' => GachaRewardKind::Physical, 'weight' => 15],
            ['name' => 'Wallpaper HD Eksklusif', 'kind' => GachaRewardKind::Wallpaper, 'weight' => 30],
            ['name' => 'Zonk', 'kind' => GachaRewardKind::Zonk, 'weight' => 50],
        ];

        foreach ($rewards as $reward) {
            GachaReward::query()->create($reward + ['is_active' => true]);
        }

        $wallpapers = [
            ['Cyberpunk Neo Tokyo Street', 'https://images.unsplash.com/photo-1578632767115-351597cf2477?w=1920&q=80'],
            ['Sunset Torii Gate Shinto Shrine', 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?w=1920&q=80'],
            ['Neon City Rain Aesthetics', 'https://images.unsplash.com/photo-1514565131-fce0801e5785?w=1920&q=80'],
            ['Fushimi Inari Shrine Path Kyoto', 'https://images.unsplash.com/photo-1478436127897-769e00d0c715?w=1920&q=80'],
            ['Futuristic Anime Mecha Horizon', 'https://images.unsplash.com/photo-1563089145-599997674d42?w=1920&q=80'],
            ['Akihabara Night Lights Otaku District', 'https://images.unsplash.com/photo-1503899036084-c55cdd92da26?w=1920&q=80'],
            ['Sakura Cherry Blossom Spring Walk', 'https://images.unsplash.com/photo-1522383225653-ed111181a951?w=1920&q=80'],
            ['Traditional Pagoda & Red Leaves', 'https://images.unsplash.com/photo-1528164344705-475426879c0d?w=1920&q=80'],
            ['Manga Panel Sketch Art Noir', 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=1920&q=80'],
            ['Cosmic Galaxy Anime Fantasy Realm', 'https://images.unsplash.com/photo-1534447677768-be436bb09401?w=1920&q=80'],
        ];

        foreach ($wallpapers as [$title, $url]) {
            GachaWallpaper::query()->create(['title' => $title, 'image_url' => $url]);
        }
    }
}
