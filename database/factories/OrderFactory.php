<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Order;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition()
    {
        return [
            'total_price' => $this->faker->randomFloat(2, 50, 300),
            'status' => 'completed',
            'payment_method' => 'COD',
            'address' => $this->faker->address(),
        ];
    }
}
