<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

class PropertyFactory extends Factory
{
    protected $model = Property::class;

    public function definition(): array
    {
        $type = $this->faker->randomElement(['apartment', 'house', 'office', 'land']);
        $listingType = $this->faker->randomElement(['booking', 'rental', 'purchase']);
        $status = $this->faker->randomElement(['available', 'booked', 'rented', 'sold']);

        return [
            'title' => $this->faker->sentence(),
            'description' => $this->faker->paragraphs(3, true),
            'booking_price' => $this->faker->numberBetween(1000, 5000),
            'rental_price' => $this->faker->numberBetween(100000, 200000),
            'purchase_price' => $this->faker->numberBetween(200000, 500000),
            'location' => $this->faker->city(),
            'type' => $type,
            'listing_type' => $listingType,
            'status' => $status,
            'image' => 'properties/default.jpg',
            'bedrooms' => $this->faker->numberBetween(1, 5),
            'bathrooms' => $this->faker->numberBetween(1, 3),
            'area' => $this->faker->numberBetween(100, 300),
            'parking' => $this->faker->boolean(),
            'created_at' => $this->faker->dateTimeBetween('-1 year'),
            'updated_at' => now(),
        ];
    }

    public function available(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'available',
            ];
        });
    }
} 