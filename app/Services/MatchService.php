<?php

namespace App\Services;

use App\Enums\ItemStatus;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class MatchService
{
    /**
     * @return array{matched: int, total: int, percentage: int}|null
     */
    public function forViewer(User $viewer, User $seller): ?array
    {
        $escape = fn (string $column) => "REPLACE(REPLACE(REPLACE({$column}, '!', '!!'), '%', '!%'), '_', '!_')";

        $row = DB::selectOne(
            'SELECT COUNT(*) AS total,
                COALESCE(SUM(CASE WHEN EXISTS (
                    SELECT 1 FROM items i
                    WHERE i.seller_id = ?
                      AND i.status = ?
                      AND i.deleted_at IS NULL
                      AND i.category_id = w.category_id
                      AND (
                        i.series_key LIKE CONCAT(\'%\', '.$escape('w.series_key').', \'%\') ESCAPE \'!\'
                        OR w.series_key LIKE CONCAT(\'%\', '.$escape('i.series_key').', \'%\') ESCAPE \'!\'
                      )
                ) THEN 1 ELSE 0 END), 0) AS matched
            FROM wishlists w
            WHERE w.user_id = ?',
            [$seller->id, ItemStatus::Available->value, $viewer->id],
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
        ];
    }
}
