<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function pay(User $user, Order $order): bool
    {
        return $this->isBuyer($user, $order);
    }

    public function complete(User $user, Order $order): bool
    {
        return $this->isBuyer($user, $order);
    }

    public function ship(User $user, Order $order): bool
    {
        return $this->isSeller($user, $order);
    }

    public function cancel(User $user, Order $order): bool
    {
        return $this->isBuyer($user, $order) || $this->isSeller($user, $order);
    }

    private function isBuyer(User $user, Order $order): bool
    {
        return $order->buyer_id === $user->id;
    }

    private function isSeller(User $user, Order $order): bool
    {
        return $order->item?->seller_id === $user->id;
    }
}
