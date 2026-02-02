<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        // Randomly decide if invoice is paid or unpaid
        $isPaid = fake()->boolean(50); // 50% chance paid or unpaid

        if ($isPaid) {
            $totalAmount = fake()->randomFloat(2, 1000000, 10000000);
            $paidAmount = $totalAmount;
            $remainingAmount = 0;
            $status = 'paid';
        } else {
            $totalAmount = fake()->randomFloat(2, 1000000, 10000000);
            $paidAmount = 0;
            $remainingAmount = $totalAmount;
            $status = 'unpaid';
        }

        $issueDate = fake()->dateTimeBetween('-3 months', 'now');
        return [
            'invoice_number' => 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
            'booking_id' => Booking::factory(),
            'user_id' => User::factory(),
            'total_amount' => $totalAmount,
            'paid_amount' => $paidAmount,
            'remaining_amount' => $remainingAmount,
            'status' => $status,
            'issue_date' => $issueDate->format('Y-m-d'),
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function unpaid(): static
    {
        return $this->state(function (array $attributes) {
            $totalAmount = $attributes['total_amount'] ?? fake()->randomFloat(2, 1000000, 10000000);
            return [
                'paid_amount' => 0,
                'remaining_amount' => $totalAmount,
                'status' => 'unpaid',
            ];
        });
    }

    public function paid(): static
    {
        return $this->state(function (array $attributes) {
            $totalAmount = $attributes['total_amount'] ?? fake()->randomFloat(2, 1000000, 10000000);
            return [
                'paid_amount' => $totalAmount,
                'remaining_amount' => 0,
                'status' => 'paid',
            ];
        });
    }
}
