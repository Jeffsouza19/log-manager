<?php

namespace App\Services;

use App\Models\Driver;
use Carbon\Carbon;

class DriverService
{
    public function getAllDrivers(array $filters = [])
    {
        $query = Driver::with(['orders' => function ($query) use ($filters) {
            $this->applyDateFilter($query, $filters, 'delivered_at');
        }])
        ->withCount([
            'orders as orders_count' => function ($query) use ($filters) {
                $this->applyDateFilter($query, $filters, 'created_at');
            },
            'orders as delivered_orders_count' => function ($query) use ($filters) {
                $query->whereNotNull('delivered_at');
                $this->applyDateFilter($query, $filters, 'delivered_at');
            }
        ]);

        if (!empty($filters['date_range'])) {
            $query->whereHas('orders', function ($query) use ($filters) {
                $query->whereNotNull('delivered_at');
                $this->applyDateFilter($query, $filters, 'delivered_at');
            });
        }

        if (!empty($filters['status'])) {
            $status = $filters['status'];
            if ($status === 'success') {
                $query->havingRaw('orders_count = delivered_orders_count AND orders_count > 0');
            } elseif ($status === 'warning') {
                $query->havingRaw('delivered_orders_count > (orders_count / 2) AND delivered_orders_count < orders_count');
            } elseif ($status === 'danger') {
                $query->havingRaw('delivered_orders_count <= (orders_count / 2) OR orders_count = 0');
            }
        }

        return $query->paginate(request('per_page', 10))
            ->appends($filters)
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

    public function getDriverOrders(Driver $driver, array $filters = [])
    {
        $query = $driver->orders();

        if (isset($filters['status']) && $filters['status'] === 'delivered') {
            $query->whereNotNull('delivered_at');
        }

        $this->applyDateFilter($query, $filters, 'created_at');

        return $query->paginate(request('per_page', 10))->appends($filters);
    }

    /**
     * @param $query
     * @param array $filters
     * @param string $column
     * @return void
     */
    private function applyDateFilter($query, array $filters, string $column): void
    {
        if (!empty($filters['date_range'])) {
            $dates = explode(' até ', $filters['date_range']);
            if (count($dates) === 2) {
                $start = Carbon::createFromFormat('d/m/Y', $dates[0])->startOfDay();
                $end = Carbon::createFromFormat('d/m/Y', $dates[1])->endOfDay();
                $query->whereBetween($column, [$start, $end]);
            } else if (count($dates) === 1) {
                $query->whereDate($column, Carbon::createFromFormat('d/m/Y', $dates[0])->startOfDay());
            }
        }
    }
}
