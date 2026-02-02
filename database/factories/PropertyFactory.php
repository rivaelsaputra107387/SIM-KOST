<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PropertyFactory extends Factory
{
    protected $model = Property::class;

    public function definition(): array
    {
        $types = ['Room', 'House', 'Boarding House'];
        $statuses = ['available', 'booked', 'maintenance'];

        return [
            'name' => fake()->company() . ' ' . fake()->randomElement(['Residence', 'House', 'Boarding House']),
            'description' => fake()->optional()->paragraph(3),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'province' => fake()->state(),
            'postal_code' => fake()->optional()->postcode(),
            'type' => fake()->randomElement($types),
            'size' => fake()->numberBetween(20, 200),
            'bedrooms' => fake()->numberBetween(1, 5),
            'bathrooms' => fake()->numberBetween(1, 3),
            'is_furnished' => fake()->boolean(60),
            'has_ac' => fake()->boolean(40),
            'has_water_heater' => fake()->boolean(50),
            'has_wifi' => fake()->boolean(70),
            'has_parking' => fake()->boolean(30),
            'monthly_price' => fake()->randomFloat(2, 500000, 5000000),
            'status' => fake()->randomElement($statuses),
            'available_from' => $this->faker->dateTimeBetween('now', '+1 month'),
            'created_by' => User::factory(),
        ];
    }

    public function available(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'available',
        ]);
    }

    public function booked(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'booked',
        ]);
    }

    public function maintenance(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'maintenance',
        ]);
    }

    public function room(): static
    {
        return $this->state(fn(array $attributes) => [
            'type' => 'Room',
            'size' => fake()->numberBetween(12, 50),
            'bedrooms' => 1,
            'bathrooms' => 1,
        ]);
    }

    public function house(): static
    {
        return $this->state(fn(array $attributes) => [
            'type' => 'House',
            'size' => fake()->numberBetween(50, 200),
            'bedrooms' => fake()->numberBetween(2, 5),
            'bathrooms' => fake()->numberBetween(1, 3),
        ]);
    }

    public function boardingHouse(): static
    {
        return $this->state(fn(array $attributes) => [
            'type' => 'Boarding House',
            'size' => fake()->numberBetween(20, 80),
            'bedrooms' => fake()->numberBetween(1, 2),
            'bathrooms' => 1,
        ]);
    }
}
