<?php

namespace App\Policies;

use App\Enums\ItemStatus;
use App\Models\Item;
use App\Models\User;

class ItemPolicy
{
    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Item $item): bool
    {
        return $this->ownsAvailable($user, $item);
    }

    public function delete(User $user, Item $item): bool
    {
        return $this->ownsAvailable($user, $item);
    }

    private function ownsAvailable(User $user, Item $item): bool
    {
        return $item->seller_id === $user->id && $item->status === ItemStatus::Available;
    }
}
