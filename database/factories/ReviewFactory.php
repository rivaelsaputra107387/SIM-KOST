<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Property;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    protected $model = Review::class;

    public function definition(): array
    {
        $reviews = [
            "Tempat yang sangat nyaman dan bersih. Fasilitas lengkap dan lokasi strategis.",
            "Properti ini sangat bagus, pemiliknya ramah dan responsif. Highly recommended!",
            "Kamar luas dan terang, ada AC dan WiFi. Cocok untuk mahasiswa atau pekerja.",
            "Lingkungan aman dan tenang. Dekat dengan pusat kota dan transportasi umum.",
            "Fasilitas sesuai dengan harga. Kamar mandi bersih dan air lancar.",
            "Parkir luas, keamanan 24 jam. Tetangga juga ramah-ramah.",
            "Tempat yang cozy untuk tinggal. Dapur bersama bisa digunakan dengan nyaman.",
            "Lokasi strategis dekat kampus dan mal. Akses transportasi mudah.",
        ];

        return [
            'user_id' => User::factory(),
            'property_id' => Property::factory(),
            'booking_id' => Booking::factory(),
            'rating' => fake()->numberBetween(1, 5),
            'review_text' => fake()->optional(80)->randomElement($reviews),
            'is_published' => fake()->boolean(90),
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => true,
        ]);
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }

    public function excellent(): static
    {
        return $this->state(fn (array $attributes) => [
            'rating' => 5,
            'review_text' => "Sangat puas dengan properti ini! Fasilitas lengkap, bersih, dan lokasi sangat strategis. Pemilik juga sangat responsif dan ramah. Highly recommended!",
        ]);
    }

    public function poor(): static
    {
        return $this->state(fn (array $attributes) => [
            'rating' => fake()->numberBetween(1, 2),
            'review_text' => "Ada beberapa hal yang perlu diperbaiki. Kondisi kamar kurang terawat dan fasilitas tidak sesuai dengan yang dijanjikan.",
        ]);
    }
}
