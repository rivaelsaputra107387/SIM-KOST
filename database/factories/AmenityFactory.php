<?php

namespace Database\Factories;

use App\Models\Amenity;
use Illuminate\Database\Eloquent\Factories\Factory;

class AmenityFactory extends Factory
{
    protected $model = Amenity::class;

    private static $amenities = [
        ['name' => 'Wi-Fi', 'icon' => 'wifi'],
        ['name' => 'Air Conditioning', 'icon' => 'snowflake'],
        ['name' => 'Water Heater', 'icon' => 'thermometer'],
        ['name' => 'Parking', 'icon' => 'car'],
        ['name' => 'Kitchen', 'icon' => 'chef-hat'],
        ['name' => 'Washing Machine', 'icon' => 'washing-machine'],
        ['name' => 'Refrigerator', 'icon' => 'refrigerator'],
        ['name' => 'Television', 'icon' => 'tv'],
        ['name' => 'Security', 'icon' => 'shield'],
        ['name' => 'Garden', 'icon' => 'flower'],
        ['name' => 'Balcony', 'icon' => 'home'],
        ['name' => 'Gym', 'icon' => 'dumbbell'],
        ['name' => 'Swimming Pool', 'icon' => 'waves'],
        ['name' => 'Elevator', 'icon' => 'arrow-up'],
        ['name' => 'CCTV', 'icon' => 'camera'],
    ];

    public function definition(): array
    {
        $amenity = fake()->randomElement(self::$amenities);

        return [
            'name' => $amenity['name'],
            'icon' => $amenity['icon'],
        ];
    }
}
