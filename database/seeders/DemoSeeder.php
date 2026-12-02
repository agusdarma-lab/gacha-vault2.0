<?php

namespace Database\Seeders;

use App\Enums\ItemCondition;
use App\Enums\ItemStatus;
use App\Enums\OrderStatus;
use App\Enums\PointReason;
use App\Enums\UserRole;
use App\Models\Item;
use App\Models\Order;
use App\Models\PointTransaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DemoSeeder extends Seeder
{
    /** @var array<string, User> */
    private array $users = [];

    /** @var array<string, Item> */
    private array $items = [];

    public function run(): void
    {
        $this->seedUsers();
        $this->seedItems();
        $this->seedOrders();
        $this->seedWishlists();

        $this->credit($this->users['mei'], 500, PointReason::AdminAdjustment, null, now()->subDay());
    }

    private function seedUsers(): void
    {
        // Local demo accounts only. Every password is "password". Never run this seeder in production.
        $password = Hash::make('password');

        $accounts = [
            ['admin', UserRole::Admin, 70],
            ['sakura', UserRole::User, 65],
            ['ren', UserRole::User, 64],
            ['yuki', UserRole::User, 63],
            ['hiro', UserRole::User, 62],
            ['mei', UserRole::User, 60],
        ];

        foreach ($accounts as [$username, $role, $daysAgo]) {
            $user = new User;
            $user->forceFill([
                'username' => $username,
                'password' => $password,
                'role' => $role,
                'gacha_points' => 0,
                'created_at' => now()->subDays($daysAgo),
                'updated_at' => now()->subDays($daysAgo),
            ])->save();

            $this->credit($user, config('gacha.start_points'), PointReason::RegistrationBonus, null, $user->created_at);
            $this->users[$username] = $user;
        }
    }

    private function seedItems(): void
    {
        $disk = Storage::disk('public');
        $disk->deleteDirectory('items');

        $rows = [
            ['gojo', 'sakura', 1, 'Nendoroid Gojo Satoru Jujutsu Kaisen Ver.', 'Jujutsu Kaisen', 620000, ItemCondition::MIB, 'item_1790504992_6ab8f02007c30.jpg', false, ItemStatus::Available, '2026-09-18 10:00:00'],
            ['op05', 'sakura', 5, 'One Piece Card Game OP-05 Booster Box Sealed', 'One Piece', 1150000, ItemCondition::MIB, 'item_1790504979_6ab8f013164d2.jpg', false, ItemStatus::Available, '2026-09-19 11:20:00'],
            ['makima', 'ren', 1, 'Scale Figure 1/7 Makima Chainsaw Man (Loose No Box)', 'Chainsaw Man', 450000, ItemCondition::Loose, 'item_1790504884_6ab8efb44938d.jpg', false, ItemStatus::Available, '2026-09-22 09:10:00'],
            ['yor', 'yuki', 2, 'Acrylic Stand Yor Forger Dress Ver.', 'Spy x Family', 110000, ItemCondition::MIB, 'item_1790504919_6ab8efd71ef4f.jpg', false, ItemStatus::Available, '2026-09-25 16:30:00'],
            ['naruto', 'hiro', 1, 'Action Figure Naruto', 'Naruto', 1000000, ItemCondition::BIB, 'item_1790499535_6ab8dacfd5832.png', false, ItemStatus::Sold, '2026-09-27 16:58:55'],
            ['kurama', 'hiro', 1, 'Action Figure Kurama', 'Naruto', 1200000, ItemCondition::MIB, 'item_1790499777_6ab8dbc17108f.png', true, ItemStatus::Sold, '2026-09-27 17:02:57'],
            ['acrylic_box', 'sakura', 2, 'Mystery Box Spesial Akrilik Fall Anime', 'Jujutsu Kaisen', 125000, ItemCondition::BIB, null, true, ItemStatus::Available, '2026-09-20 13:00:00'],
            ['anya', 'sakura', 3, 'Nesoberi Anya Forger Pajama Mega Size', 'Spy x Family', 320000, ItemCondition::BIB, null, false, ItemStatus::Booked, '2026-09-21 15:40:00'],
            ['hololive', 'ren', 6, 'Blind Box Can Badge SSR Hololive Gen 3', 'Hololive', 65000, ItemCondition::MIB, null, true, ItemStatus::Available, '2026-09-23 12:00:00'],
            ['bleach', 'ren', 4, 'Artbook Official Bleach: JET Special Edition', 'Bleach', 850000, ItemCondition::BIB, null, false, ItemStatus::Sold, '2026-09-24 14:15:00'],
            ['pochita', 'yuki', 3, 'Plushie Mini Pochita Chainsaw Man', 'Chainsaw Man', 135000, ItemCondition::Loose, null, false, ItemStatus::Booked, '2026-09-26 10:45:00'],
            ['frieren', 'ren', 3, 'Plushie Frieren Beyond Journey\'s End', 'Sousou no Frieren', 280000, ItemCondition::BIB, null, false, ItemStatus::Booked, '2026-10-02 19:00:00'],
        ];

        foreach ($rows as [$key, $seller, $categoryId, $title, $series, $price, $condition, $image, $mystery, $status, $createdAt]) {
            $path = $image ? $disk->putFile('items', new File(database_path('seeders/images/'.$image))) : null;

            $item = new Item;
            $item->forceFill([
                'seller_id' => $this->users[$seller]->id,
                'category_id' => $categoryId,
                'title' => $title,
                'series' => $series,
                'price' => $price,
                'condition' => $condition,
                'image_path' => $path ?: null,
                'is_mystery' => $mystery,
                'status' => $status,
                'created_at' => Carbon::parse($createdAt),
                'updated_at' => Carbon::parse($createdAt),
            ])->save();

            $this->items[$key] = $item;
        }
    }

    private function seedOrders(): void
    {
        $this->order('yuki', 'gojo', OrderStatus::Cancelled, Carbon::parse('2026-10-05 10:00:00'), [
            'cancelled_at' => Carbon::parse('2026-10-05 18:00:00'),
        ]);

        $this->order('yuki', 'bleach', OrderStatus::Completed, Carbon::parse('2026-10-10 09:00:00'), [
            'paid_at' => Carbon::parse('2026-10-10 09:30:00'),
            'shipped_at' => Carbon::parse('2026-10-11 08:00:00'),
            'completed_at' => Carbon::parse('2026-10-14 15:00:00'),
        ]);

        $this->order('mei', 'naruto', OrderStatus::Completed, Carbon::parse('2026-10-20 11:00:00'), [
            'paid_at' => Carbon::parse('2026-10-20 11:15:00'),
            'shipped_at' => Carbon::parse('2026-10-21 10:00:00'),
            'completed_at' => Carbon::parse('2026-10-24 16:00:00'),
        ]);

        $this->order('sakura', 'kurama', OrderStatus::Completed, Carbon::parse('2026-11-02 13:00:00'), [
            'paid_at' => Carbon::parse('2026-11-02 13:20:00'),
            'shipped_at' => Carbon::parse('2026-11-03 09:00:00'),
            'completed_at' => Carbon::parse('2026-11-06 12:00:00'),
        ]);

        $this->order('mei', 'frieren', OrderStatus::Shipping, now()->subDays(4), [
            'paid_at' => now()->subDays(4)->addHour(),
            'shipped_at' => now()->subDays(2),
        ]);

        $this->order('ren', 'pochita', OrderStatus::Paid, now()->subDay(), [
            'paid_at' => now()->subDay()->addMinutes(20),
        ]);

        $this->order('mei', 'anya', OrderStatus::Pending, now()->subHours(3));
    }

    private function seedWishlists(): void
    {
        $entries = [
            'mei' => [[1, 'Jujutsu Kaisen'], [3, 'Chainsaw Man'], [5, 'One Piece'], [2, 'Spy x Family']],
            'ren' => [[3, 'Spy x Family'], [1, 'Naruto']],
            'yuki' => [[1, 'Naruto Shippuden'], [6, 'Hololive']],
        ];

        foreach ($entries as $username => $rows) {
            foreach ($rows as [$categoryId, $series]) {
                $this->users[$username]->wishlists()->create(['category_id' => $categoryId, 'series' => $series]);
            }
        }
    }

    private function order(string $buyer, string $itemKey, OrderStatus $status, Carbon $createdAt, array $stamps = []): Order
    {
        $item = $this->items[$itemKey];
        $updatedAt = collect($stamps)->filter()->max() ?? $createdAt;

        $order = new Order;
        $order->forceFill([
            'buyer_id' => $this->users[$buyer]->id,
            'item_id' => $item->id,
            'status' => $status,
            'created_at' => $createdAt,
            'updated_at' => $updatedAt,
        ] + $stamps)->save();

        if ($status === OrderStatus::Completed && $item->price >= config('gacha.min_order_price')) {
            $points = config('gacha.order_points');
            $this->credit($order->buyer, $points, PointReason::OrderCompleted, $order, $order->completed_at);
            $this->credit($item->seller, $points, PointReason::OrderCompleted, $order, $order->completed_at);
        }

        return $order;
    }

    private function credit(User $user, int $amount, PointReason $reason, ?Order $order, Carbon $at): void
    {
        $user = $this->users[$user->username] ?? $user;
        $user->gacha_points += $amount;
        $user->save();

        (new PointTransaction)->forceFill([
            'user_id' => $user->id,
            'amount' => $amount,
            'reason' => $reason,
            'order_id' => $order?->id,
            'balance_after' => $user->gacha_points,
            'created_at' => $at,
            'updated_at' => $at,
        ])->save();
    }
}
