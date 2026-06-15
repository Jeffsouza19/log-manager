<?php

namespace Database\Factories;

use App\Models\Driver;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'code' => $this->faker->numerify('##########'),
            'address' => $this->faker->address(),
            'delivered_at' => $this->faker->optional()->dateTimeBetween('-1 month', 'now'),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'driver_id' => Driver::inRandomOrder()->first()->id ?? Driver::factory(),
        ];
    }
}
