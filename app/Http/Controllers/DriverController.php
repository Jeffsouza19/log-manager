<?php

namespace App\Http\Controllers;

use App\Http\Requests\DriverRequest;
use App\Http\Resources\DriverResource;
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

    public function create()
    {
    }

    public function store(DriverRequest $request)
    {
    }

    public function show($id)
    {
    }

    public function edit($id)
    {
    }

    public function update(DriverRequest $request, $id)
    {
    }

    public function destroy($id)
    {
    }
}
