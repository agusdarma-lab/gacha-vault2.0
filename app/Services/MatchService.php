<?php

namespace App\Services;

use App\Enums\ItemStatus;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class MatchService
{
    /**
     * Compare the viewer's wishlist with another user.
     *
     * A viewer wishlist entry counts as matched when the other user either
     * sells an available item in the same category and series, or wants the
     * same category and series on their own wishlist. Series match when one
     * normalized series_key contains the other.
     *
     * @return array{matched: int, total: int, percentage: int, in_items: int, in_wishlist: int}|null
     */
    public function forViewer(User $viewer, User $seller): ?array
    {
        $row = DB::selectOne(
            'SELECT COUNT(*) AS total,
                COALESCE(SUM(t.in_items OR t.in_wishlist), 0) AS matched,
                COALESCE(SUM(t.in_items), 0) AS in_items,
                COALESCE(SUM(t.in_wishlist), 0) AS in_wishlist
            FROM (
                SELECT
                    EXISTS (
                        SELECT 1 FROM items i
                        WHERE i.seller_id = ?
                          AND i.status = ?
                          AND i.deleted_at IS NULL
                          AND i.category_id = w.category_id
                          AND ('.$this->seriesOverlap('i.series_key', 'w.series_key').')
                    ) AS in_items,
                    EXISTS (
                        SELECT 1 FROM wishlists sw
                        WHERE sw.user_id = ?
                          AND sw.category_id = w.category_id
                          AND ('.$this->seriesOverlap('sw.series_key', 'w.series_key').')
                    ) AS in_wishlist
                FROM wishlists w
                WHERE w.user_id = ?
            ) t',
            [$seller->id, ItemStatus::Available->value, $seller->id, $viewer->id],
        );

        $total = (int) $row->total;

        if ($total === 0) {
            return null;
        }

        $matched = (int) $row->matched;

        return [
            'matched' => $matched,
            'total' => $total,
            'percentage' => (int) round($matched / $total * 100),
            'in_items' => (int) $row->in_items,
            'in_wishlist' => (int) $row->in_wishlist,
        ];
    }

    /**
     * SQL that is true when either series key contains the other, with LIKE
     * wildcards in the stored values escaped.
     */
    private function seriesOverlap(string $a, string $b): string
    {
        $escape = fn (string $column) => "REPLACE(REPLACE(REPLACE({$column}, '!', '!!'), '%', '!%'), '_', '!_')";

        return "{$a} LIKE CONCAT('%', {$escape($b)}, '%') ESCAPE '!'"
            ." OR {$b} LIKE CONCAT('%', {$escape($a)}, '%') ESCAPE '!'";
    }
}
