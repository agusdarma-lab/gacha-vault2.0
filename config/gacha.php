<?php

return [
    'start_points' => (int) env('GACHA_START_POINTS', 100),
    'order_points' => (int) env('GACHA_ORDER_POINTS', 50),
    'min_order_price' => (int) env('GACHA_MIN_ORDER_PRICE', 100000),
    'daily_points_cap' => (int) env('GACHA_DAILY_POINTS_CAP', 200),
    'draw_cost' => (int) env('GACHA_DRAW_COST', 500),
    'pending_order_hours' => (int) env('GACHA_PENDING_ORDER_HOURS', 24),
];
