<?php

namespace App\Services;

use App\Enums\GachaDrawStatus;
use App\Enums\GachaRewardKind;
use App\Enums\PointReason;
use App\Exceptions\DomainException;
use App\Exceptions\InsufficientPointsException;
use App\Models\GachaDraw;
use App\Models\GachaReward;
use App\Models\GachaWallpaper;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class GachaService
{
    public function __construct(private readonly PointService $points) {}

    public function cost(): int
    {
        return (int) config('gacha.draw_cost');
    }

    /**
     * @return Collection<int, array{reward: GachaReward, percentage: float}>
     */
    public function rates(): Collection
    {
        $rewards = GachaReward::query()->active()->orderByDesc('weight')->orderBy('id')->get();
        $total = (int) $rewards->sum('weight');

        return $rewards->map(fn (GachaReward $reward) => [
            'reward' => $reward,
            'percentage' => $total > 0 ? round($reward->weight / $total * 100, 1) : 0.0,
        ]);
    }

    public function draw(User $user): GachaDraw
    {
        $cost = $this->cost();

        $draw = DB::transaction(function () use ($user, $cost): GachaDraw {
            $locked = User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();

            if ($locked->gacha_points < $cost) {
                throw new InsufficientPointsException('Poin kamu belum cukup. Satu tarikan membutuhkan '.number_format($cost, 0, ',', '.').' poin.');
            }

            $reward = $this->pickReward();
            $wallpaper = $reward->kind === GachaRewardKind::Wallpaper ? $this->pickWallpaper() : null;
            $downloadUrl = $wallpaper?->image_url;

            $draw = GachaDraw::query()->create([
                'user_id' => $locked->id,
                'gacha_reward_id' => $reward->id,
                'reward_name' => $wallpaper ? $reward->name.': '.$wallpaper->title : $reward->name,
                'kind' => $reward->kind,
                'download_url' => $downloadUrl,
                'status' => $reward->kind === GachaRewardKind::Zonk ? GachaDrawStatus::None : GachaDrawStatus::Unclaimed,
            ]);

            $this->points->debit($locked, $cost, PointReason::GachaDraw, draw: $draw);

            return $draw;
        });

        $user->refresh();

        return $draw;
    }

    public function claim(User $user, GachaDraw $draw, string $address): void
    {
        DB::transaction(function () use ($user, $draw, $address): void {
            $affected = GachaDraw::query()
                ->whereKey($draw->getKey())
                ->where('user_id', $user->id)
                ->where('kind', GachaRewardKind::Physical)
                ->where('status', GachaDrawStatus::Unclaimed)
                ->update([
                    'status' => GachaDrawStatus::Claimed,
                    'shipping_address' => $address,
                    'claimed_at' => now(),
                    'updated_at' => now(),
                ]);

            if ($affected !== 1) {
                throw new DomainException('Hadiah ini sudah diklaim atau tidak bisa diklaim.');
            }
        });
    }

    public function markShipped(GachaDraw $draw): void
    {
        DB::transaction(function () use ($draw): void {
            $affected = GachaDraw::query()
                ->whereKey($draw->getKey())
                ->where('kind', GachaRewardKind::Physical)
                ->where('status', GachaDrawStatus::Claimed)
                ->update([
                    'status' => GachaDrawStatus::Shipped,
                    'shipped_at' => now(),
                    'updated_at' => now(),
                ]);

            if ($affected !== 1) {
                throw new DomainException('Klaim ini sudah dikirim atau belum diklaim pemiliknya.');
            }
        });
    }

    public function wallpaperUrl(User $user, GachaDraw $draw): string
    {
        if ($draw->user_id !== $user->id || $draw->kind !== GachaRewardKind::Wallpaper || blank($draw->download_url)) {
            throw new DomainException('Wallpaper ini tidak tersedia untukmu.');
        }

        GachaDraw::query()
            ->whereKey($draw->getKey())
            ->where('status', GachaDrawStatus::Unclaimed)
            ->update(['status' => GachaDrawStatus::Claimed, 'claimed_at' => now(), 'updated_at' => now()]);

        return $draw->download_url;
    }

    private function pickReward(): GachaReward
    {
        $rewards = GachaReward::query()->active()->orderBy('id')->get();
        $total = (int) $rewards->sum('weight');

        if ($total <= 0) {
            throw new DomainException('Altar gacha sedang ditutup. Coba lagi nanti.');
        }

        $roll = random_int(1, $total);

        foreach ($rewards as $reward) {
            $roll -= $reward->weight;

            if ($roll <= 0) {
                return $reward;
            }
        }

        return $rewards->last();
    }

    private function pickWallpaper(): GachaWallpaper
    {
        $count = GachaWallpaper::query()->count();

        if ($count === 0) {
            throw new DomainException('Koleksi wallpaper sedang kosong. Coba lagi nanti.');
        }

        return GachaWallpaper::query()->orderBy('id')->skip(random_int(0, $count - 1))->firstOrFail();
    }
}
