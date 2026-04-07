<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $orderType = $this->faker->randomElement(['booking', 'rental', 'purchase']);
        $startDate = $this->faker->dateTimeBetween('now', '+1 month');
        $endDate = $this->faker->dateTimeBetween($startDate, '+2 months');

        return [
            'user_id' => User::factory(),
            'property_id' => Property::factory(),
            'order_type' => $orderType,
            'start_date' => $orderType === 'booking' ? $startDate : null,
            'end_date' => $orderType === 'booking' ? $endDate : null,
            'lease_duration' => $orderType === 'rental' ? $this->faker->numberBetween(6, 24) : null,
            'status' => $this->faker->randomElement(['pending', 'approved', 'rejected', 'canceled', 'completed']),
            'total_amount' => $this->faker->numberBetween(1000, 1000000),
            'document' => null,
            'customer_signed' => false,
            'admin_signed' => false,
            'wallet_address' => $orderType === 'purchase' ? '0x' . $this->faker->sha1() : null,
            'created_at' => $this->faker->dateTimeBetween('-1 year'),
            'updated_at' => now(),
        ];
    }
} 