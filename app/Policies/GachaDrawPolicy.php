<?php

namespace App\Policies;

use App\Enums\GachaRewardKind;
use App\Models\GachaDraw;
use App\Models\User;

class GachaDrawPolicy
{
    public function claim(User $user, GachaDraw $draw): bool
    {
        return $draw->user_id === $user->id && $draw->kind === GachaRewardKind::Physical;
    }

    public function download(User $user, GachaDraw $draw): bool
    {
        return $draw->user_id === $user->id && $draw->kind === GachaRewardKind::Wallpaper;
    }
}
