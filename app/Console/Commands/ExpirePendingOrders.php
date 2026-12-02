<?php

namespace App\Console\Commands;

use App\Enums\OrderStatus;
use App\Exceptions\DomainException;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Console\Command;

class ExpirePendingOrders extends Command
{
    protected $signature = 'orders:expire';

    protected $description = 'Cancel pending orders older than the configured payment window and release their items';

    public function handle(OrderService $orders): int
    {
        $cutoff = now()->subHours((int) config('gacha.pending_order_hours'));
        $expired = 0;

        Order::query()
            ->where('status', OrderStatus::Pending)
            ->where('created_at', '<=', $cutoff)
            ->chunkById(100, function ($batch) use ($orders, $cutoff, &$expired): void {
                foreach ($batch as $order) {
                    try {
                        $orders->expire($order, $cutoff);
                        $expired++;
                    } catch (DomainException) {
                        continue;
                    }
                }
            });

        $this->info("Expired {$expired} pending order(s).");

        return self::SUCCESS;
    }
}
