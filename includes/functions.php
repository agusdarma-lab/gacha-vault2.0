<?php

function calculateMatchPercentage(PDO $pdo, int $buyer_id, int $seller_id): array
{
    if ($buyer_id === $seller_id) {
        return [
            'percentage'     => 0,
            'total_matches'  => 0,
            'total_wishlist' => 0
        ];
    }

    try {
        $stmt_wish = $pdo->prepare("
            SELECT category_id, LOWER(TRIM(series_name)) AS series_name 
            FROM wishlists 
            WHERE user_id = :buyer_id
        ");
        $stmt_wish->execute(['buyer_id' => $buyer_id]);
        $wishlists = $stmt_wish->fetchAll();

        $total_wishlist = count($wishlists);

        if ($total_wishlist === 0) {
            return [
                'percentage'     => 0,
                'total_matches'  => 0,
                'total_wishlist' => 0
            ];
        }

        $stmt_items = $pdo->prepare("
            SELECT category_id, LOWER(TRIM(series)) AS series_name 
            FROM items 
            WHERE seller_id = :seller_id AND status = 'Available'
        ");
        $stmt_items->execute(['seller_id' => $seller_id]);
        $seller_items = $stmt_items->fetchAll();

        if (empty($seller_items)) {
            return [
                'percentage'     => 0,
                'total_matches'  => 0,
                'total_wishlist' => $total_wishlist
            ];
        }

        $matches = 0;
        foreach ($wishlists as $wish) {
            foreach ($seller_items as $item) {
                $is_category_match = ($wish['category_id'] == $item['category_id']);
                $is_series_match   = (
                    !empty($wish['series_name']) &&
                    (str_contains($item['series_name'], $wish['series_name']) || str_contains($wish['series_name'], $item['series_name']))
                );

                if ($is_category_match && $is_series_match) {
                    $matches++;
                    break;
                }
            }
        }

        $percentage = min(100, (int) round(($matches / $total_wishlist) * 100));

        return [
            'percentage'     => $percentage,
            'total_matches'  => $matches,
            'total_wishlist' => $total_wishlist
        ];
    } catch (PDOException $e) {
        return [
            'percentage'     => 0,
            'total_matches'  => 0,
            'total_wishlist' => 0,
            'error'          => $e->getMessage()
        ];
    }
}

function rollGacha(PDO $pdo, int $user_id): array
{
    $cost = 500;

    try {
        $stmt_user = $pdo->prepare("SELECT gacha_points FROM users WHERE id = :id LIMIT 1");
        $stmt_user->execute(['id' => $user_id]);
        $user = $stmt_user->fetch();

        if (!$user || $user['gacha_points'] < $cost) {
            return [
                'success' => false,
                'message' => 'Poin tidak cukup! Selesaikan transaksi untuk mendapatkan poin.'
            ];
        }

        $roll = mt_rand(1, 100);

        $stmt_pool = $pdo->prepare("
            SELECT * FROM gacha_pool 
            WHERE :roll BETWEEN min_roll AND max_roll 
            LIMIT 1
        ");
        $stmt_pool->execute(['roll' => $roll]);
        $reward = $stmt_pool->fetch();

        if (!$reward) {
            return [
                'success' => false,
                'message' => 'Terjadi kendala pada mesin gacha.'
            ];
        }

        $download_url = null;
        $reward_display_name = $reward['reward_name'];
        $initial_status = ($reward['reward_name'] === 'Zonk! (Hanya dapat senyuman kurir)') ? 'None' : 'Unclaimed';

        if ($reward['id'] == 3) {
            $wp_stmt = $pdo->query("SELECT title, image_url FROM gacha_wallpapers ORDER BY RAND() LIMIT 1");
            $random_wp = $wp_stmt->fetch();
            if ($random_wp) {
                $download_url = $random_wp['image_url'];
                $reward_display_name = "Wallpaper: " . $random_wp['title'];
            }
        }

        $pdo->beginTransaction();

        $stmt_deduct = $pdo->prepare("UPDATE users SET gacha_points = gacha_points - :cost WHERE id = :id");
        $stmt_deduct->execute(['cost' => $cost, 'id' => $user_id]);

        $stmt_hist = $pdo->prepare("
            INSERT INTO user_gachas (user_id, reward_id, reward_name, type, download_url, status)
            VALUES (:user_id, :reward_id, :reward_name, :type, :download_url, :status)
        ");
        $stmt_hist->execute([
            'user_id'      => $user_id,
            'reward_id'    => $reward['id'],
            'reward_name'  => $reward_display_name,
            'type'         => $reward['type'],
            'download_url' => $download_url,
            'status'       => $initial_status
        ]);

        $pdo->commit();

        $_SESSION['gacha_points'] = $user['gacha_points'] - $cost;

        return [
            'success' => true,
            'roll'    => $roll,
            'reward'  => [
                'reward_name'  => $reward_display_name,
                'type'         => $reward['type'],
                'download_url' => $download_url
            ],
            'message' => "Selamat! Kamu memperoleh: " . $reward_display_name
        ];
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return [
            'success' => false,
            'message' => 'Gangguan server: ' . $e->getMessage()
        ];
    }
}
