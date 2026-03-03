<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Client;
use App\Models\Order;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
public function definition(): array
{
    return [
        'client_id' => Client::factory(),
        'order_number' => 'ORD-' . fake()->unique()->numberBetween(1000, 9999),
        'order_date' => now(),
        'total_amount' => fake()->randomFloat(2, 20, 1000),
        'status' => Order::STATUS_PENDING,    
        ];
}
}
