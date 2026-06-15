<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Services\DriverService;

class DriverController extends Controller
{

    protected $driverService;

    public function __construct(DriverService $driverService)
    {
        $this->driverService = $driverService;
    }

    public function index()
    {
        $filters = request()->only(['status', 'date_range']);
        $drivers = $this->driverService->getAllDrivers($filters);

        return view('drivers', compact('drivers'));
    }

    public function orders(Driver $driver)
    {
        $filters = request()->only(['date_range', 'status']);
        $orders = $this->driverService->getDriverOrders($driver, $filters);

        return view('partials.orders_table', compact('orders', 'driver'));
    }
}
