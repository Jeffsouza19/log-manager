<?php

namespace App\Services;

use App\Models\Driver;

class DriverService
{
    public function getAllDrivers()
    {
        return Driver::with('orders')
            ->withCount([
                'orders',
                'orders as delivered_orders_count' => function ($query) {
                    $query->whereNotNull('delivered_at');
                }
            ])
            ->paginate(request('per_page', 10))
            ->through(function ($item) {
                if ($item->orders_count === $item->delivered_orders_count && $item->orders_count > 0) {
                    $item->color = 'success';
                } else if ($item->delivered_orders_count > ($item->orders_count / 2)) {
                    $item->color = 'warning';
                } else {
                    $item->color = 'danger';
                }
                return $item;
            });
    }
}
