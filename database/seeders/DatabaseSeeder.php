<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\Order;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Driver::factory(20)->create();
        Order::factory(100)->create();
    }
}
