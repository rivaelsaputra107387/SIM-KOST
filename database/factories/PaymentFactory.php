<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\PaymentAccount;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        $paymentMethods = ['Bank Transfer', 'Cash', 'E-Wallet', 'Credit Card'];
        $bankNames = ['BCA', 'Mandiri', 'BNI', 'BRI', 'CIMB Niaga', 'Danamon'];
        $statuses = ['pending', 'verified', 'rejected'];

        $paymentDate = fake()->dateTimeBetween('-1 month', 'now');

        return [
            'booking_id' => Booking::factory(),
            'payment_account_id' => PaymentAccount::factory(),
            'payment_code' => 'PAY-' . strtoupper(Str::random(10)),
            'amount' => fake()->randomFloat(2, 500000, 5000000),
            'payment_method' => fake()->randomElement($paymentMethods),
            'bank_name' => fake()->optional()->randomElement($bankNames),
            'account_number' => fake()->optional()->numerify('##########'),
            'account_name' => fake()->optional()->name(),
            'proof_of_payment' => fake()->optional()->filePath(),
            'status' => fake()->randomElement($statuses),
            'payment_type' => 'monthly_rent',
            'payment_date' => $paymentDate->format('Y-m-d'),
            'notes' => fake()->optional()->sentence(),
            'verified_by' => fake()->optional()->randomElement([User::factory(), null]),
            'verified_at' => fake()->optional()->dateTimeBetween('-1 week', 'now'),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
            'verified_by' => null,
            'verified_at' => null,
        ]);
    }

    public function verified(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'verified',
            'verified_by' => User::factory(),
            'verified_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
            'verified_by' => User::factory(),
            'verified_at' => now(),
        ]);
    }

    public function bankTransfer(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_method' => 'Bank Transfer',
            'bank_name' => fake()->randomElement(['BCA', 'Mandiri', 'BNI', 'BRI']),
            'account_number' => fake()->numerify('##########'),
            'account_name' => fake()->name(),
        ]);
    }

    public function cash(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_method' => 'Cash',
            'bank_name' => null,
            'account_number' => null,
            'account_name' => null,
        ]);
    }
}
