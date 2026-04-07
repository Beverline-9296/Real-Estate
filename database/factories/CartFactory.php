<?php

namespace Database\Factories;

use App\Models\Cart;
use App\Models\User;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

class CartFactory extends Factory
{
    protected $model = Cart::class;

    public function definition(): array
    {
        $property = Property::factory()->create(['status' => 'available']);
        $order_type = $this->faker->randomElement(['booking', 'rental', 'purchase']);
        
        return [
            'user_id' => User::factory(),
            'property_id' => $property->id,
            'order_type' => $order_type,
            'start_date' => $order_type === 'booking' ? $this->faker->dateTimeBetween('now', '+1 month') : null,
            'end_date' => $order_type === 'booking' ? $this->faker->dateTimeBetween('+1 month', '+2 months') : null,
            'lease_duration' => $order_type === 'rental' ? $this->faker->numberBetween(6, 24) : null,
            'total_amount' => function (array $attributes) use ($property, $order_type) {
                $cart = new Cart([
                    'order_type' => $order_type,
                    'start_date' => $attributes['start_date'],
                    'end_date' => $attributes['end_date'],
                    'lease_duration' => $attributes['lease_duration'],
                ]);
                $cart->property = $property;
                return $cart->calculateTotal();
            },
            'created_at' => $this->faker->dateTimeBetween('-1 month'),
            'updated_at' => now(),
        ];
    }
} 