<?php

namespace Database\Factories;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NotificationFactory extends Factory
{
    protected $model = Notification::class;

    private static $notifications = [
        [
            'title' => 'Booking Confirmation',
            'message' => 'Your booking has been confirmed. Please proceed with the payment.',
            'type' => 'success',
        ],
        [
            'title' => 'Payment Reminder',
            'message' => 'Your monthly rent payment is due in 3 days. Please make the payment to avoid late fees.',
            'type' => 'warning',
        ],
        [
            'title' => 'Payment Verified',
            'message' => 'Your payment has been verified and processed successfully.',
            'type' => 'success',
        ],
        [
            'title' => 'Booking Cancelled',
            'message' => 'Your booking has been cancelled. Please contact support for more information.',
            'type' => 'danger',
        ],
        [
            'title' => 'Welcome Message',
            'message' => 'Welcome to our rental platform! Complete your profile to get started.',
            'type' => 'info',
        ],
        [
            'title' => 'Maintenance Schedule',
            'message' => 'Scheduled maintenance for your property will be conducted tomorrow from 9 AM to 12 PM.',
            'type' => 'info',
        ],
        [
            'title' => 'Review Request',
            'message' => 'How was your experience? Please leave a review for the property you stayed in.',
            'type' => 'info',
        ],
        [
            'title' => 'Contract Expiring',
            'message' => 'Your rental contract will expire in 30 days. Please contact us for renewal.',
            'type' => 'warning',
        ],
    ];

    public function definition(): array
    {
        $notification = fake()->randomElement(self::$notifications);
        $types = ['info', 'warning', 'success', 'danger'];

        return [
            'user_id' => User::factory(),
            'title' => $notification['title'],
            'message' => $notification['message'],
            'type' => $notification['type'] ?? fake()->randomElement($types),
            'link' => fake()->optional()->url(),
            'is_read' => fake()->boolean(30),
        ];
    }

    public function unread(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_read' => false,
        ]);
    }

    public function read(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_read' => true,
        ]);
    }

    public function info(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'info',
        ]);
    }

    public function warning(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'warning',
        ]);
    }

    public function success(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'success',
        ]);
    }

    public function danger(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'danger',
        ]);
    }
}
