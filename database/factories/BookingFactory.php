<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-3 months', '+1 month');
        $durationMonths = fake()->numberBetween(1, 12);
        $endDate = clone $startDate;
        $endDate->modify("+{$durationMonths} months");

        $statuses = ['pending', 'confirmed', 'cancelled', 'completed'];

        return [
            'booking_code' => 'BK-' . strtoupper(Str::random(8)),
            'user_id' => User::factory(),
            'property_id' => Property::factory(),
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'duration_months' => $durationMonths,
            'total_price' => fake()->randomFloat(2, 1000000, 20000000),
            'status' => fake()->randomElement($statuses),
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'confirmed',
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
        ]);
    }

    public function configure(): static
    {
        return $this->afterMaking(function (Booking $booking) {
            // Calculate total price based on property monthly price
            if ($booking->property && $booking->duration_months) {
                $booking->total_price = $booking->property->monthly_price * $booking->duration_months;
            }
        });
    }
}
