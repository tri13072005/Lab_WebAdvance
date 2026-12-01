<?php

namespace Database\Factories;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'cart_id' => Cart::factory(),
            'code' => 'ORD-'.fake()->unique()->numerify('########'),
            'full_name' => fake()->name(),
            'phone_number' => fake()->phoneNumber(),
            'email' => fake()->safeEmail(),
            'shipping_address' => fake()->address(),
            'coupon_code' => null,
            'notes' => null,
            'status' => Order::STATUS_PENDING,
        ];
    }
}
