<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\Amenity;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\PaymentAccount;
use App\Models\UserProfile;
use App\Models\Review;
use App\Models\Notification;
use App\Models\Invoice;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Inisialisasi Settings
        $this->call(SettingSeeder::class);

        // 1. Create Default Admin and User
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'role' => User::ROLES['Admin'],
            'password' => Hash::make('password'),
        ]);

        $defaultUser = User::factory()->create([
            'name' => 'User',
            'email' => 'user@gmail.com',
            'role' => User::ROLES['User'],
            'password' => Hash::make('password'),
        ]);

        // Combine all users
        $allUsers = collect([$admin, $defaultUser]);
        $adminUsers = $allUsers->where('role', User::ROLES['Admin']);
        $normalUsers = $allUsers->where('role', User::ROLES['User']);

        // 2. Create User Profile for default user only
        UserProfile::create([
            'user_id' => $defaultUser->id,
            'phone_number' => '6281281176622',
            'address' => 'Jl. Test Address No. 123',
            'city' => 'Jakarta',
            'province' => 'DKI Jakarta',
            'postal_code' => '12345',
            'emergency_contact_name' => 'Emergency Contact',
            'emergency_contact_phone' => '081234567890',
        ]);

        // 3. Create Payment Accounts
        $paymentAccounts = PaymentAccount::factory(3)->active()->create();

        // 4. Create Amenities
        $amenities = Amenity::factory(10)->create();

        // 5. Create Properties with Class Types and Daily Price Logic
        $properties = collect();

        // Helper function to calculate daily and monthly price
        $calculatePrices = function ($dailyPriceRange) {
            $dailyPrice = rand($dailyPriceRange[0], $dailyPriceRange[1]);
            $monthlyPrice = $dailyPrice * 30;
            return compact('dailyPrice', 'monthlyPrice');
        };

        // Kelas 1 (Premium) - Harga tinggi
        $kelas1Properties = collect();
        for ($i = 0; $i < 2; $i++) {
            $prices = $calculatePrices([100000, 166667]); // 100k-166k per hari = 3-5jt per bulan
            $kelas1Properties->push(Property::factory()->room()->available()->create([
                'created_by' => $adminUsers->random()->id,
                'class_type' => 'kelas_1',
                'daily_price' => $prices['dailyPrice'],
                'monthly_price' => $prices['monthlyPrice'],
            ]));
        }

        $kelas1House = collect();
        for ($i = 0; $i < 2; $i++) {
            $prices = $calculatePrices([166667, 266667]); // 166k-266k per hari = 5-8jt per bulan
            $kelas1House->push(Property::factory()->house()->available()->create([
                'created_by' => $adminUsers->random()->id,
                'class_type' => 'kelas_1',
                'daily_price' => $prices['dailyPrice'],
                'monthly_price' => $prices['monthlyPrice'],
            ]));
        }

        // Kelas 2 (Menengah) - Harga sedang
        $kelas2Properties = collect();
        for ($i = 0; $i < 3; $i++) {
            $prices = $calculatePrices([50000, 100000]); // 50k-100k per hari = 1.5-3jt per bulan
            $kelas2Properties->push(Property::factory()->room()->available()->create([
                'created_by' => $adminUsers->random()->id,
                'class_type' => 'kelas_2',
                'daily_price' => $prices['dailyPrice'],
                'monthly_price' => $prices['monthlyPrice'],
            ]));
        }

        $kelas2House = collect();
        for ($i = 0; $i < 2; $i++) {
            $prices = $calculatePrices([100000, 166667]); // 100k-166k per hari = 3-5jt per bulan
            $kelas2House->push(Property::factory()->house()->available()->create([
                'created_by' => $adminUsers->random()->id,
                'class_type' => 'kelas_2',
                'daily_price' => $prices['dailyPrice'],
                'monthly_price' => $prices['monthlyPrice'],
            ]));
        }

        // Kelas 3 (Ekonomis) - Harga rendah
        $kelas3Properties = collect();
        for ($i = 0; $i < 3; $i++) {
            $prices = $calculatePrices([16667, 50000]); // 16k-50k per hari = 500k-1.5jt per bulan
            $kelas3Properties->push(Property::factory()->room()->available()->create([
                'created_by' => $adminUsers->random()->id,
                'class_type' => 'kelas_3',
                'daily_price' => $prices['dailyPrice'],
                'monthly_price' => $prices['monthlyPrice'],
            ]));
        }

        $kelas3Boarding = collect();
        for ($i = 0; $i < 3; $i++) {
            $prices = $calculatePrices([26667, 66667]); // 26k-66k per hari = 800k-2jt per bulan
            $kelas3Boarding->push(Property::factory()->boardingHouse()->available()->create([
                'created_by' => $adminUsers->random()->id,
                'class_type' => 'kelas_3',
                'daily_price' => $prices['dailyPrice'],
                'monthly_price' => $prices['monthlyPrice'],
            ]));
        }

        // Properties dengan status lain (random class)
        $bookedProperties = collect();
        for ($i = 0; $i < 3; $i++) {
            $prices = $calculatePrices([30000, 150000]); // Random range untuk mixed class
            $bookedProperties->push(Property::factory()->booked()->create([
                'created_by' => $adminUsers->random()->id,
                'class_type' => collect(['kelas_1', 'kelas_2', 'kelas_3'])->random(),
                'daily_price' => $prices['dailyPrice'],
                'monthly_price' => $prices['monthlyPrice'],
            ]));
        }

        $maintenanceProperties = collect();
        for ($i = 0; $i < 2; $i++) {
            $prices = $calculatePrices([25000, 120000]); // Random range untuk mixed class
            $maintenanceProperties->push(Property::factory()->maintenance()->create([
                'created_by' => $adminUsers->random()->id,
                'class_type' => collect(['kelas_1', 'kelas_2', 'kelas_3'])->random(),
                'daily_price' => $prices['dailyPrice'],
                'monthly_price' => $prices['monthlyPrice'],
            ]));
        }

        // Gabungkan semua properties
        $properties = $kelas1Properties->merge($kelas1House)
            ->merge($kelas2Properties)
            ->merge($kelas2House)
            ->merge($kelas3Properties)
            ->merge($kelas3Boarding)
            ->merge($bookedProperties)
            ->merge($maintenanceProperties);

        // 6. Create Property Images
        $properties->each(function ($property) {
            PropertyImage::factory()->primary()->create([
                'property_id' => $property->id
            ]);

            PropertyImage::factory(rand(2, 4))->create([
                'property_id' => $property->id
            ]);
        });

        // 7. Attach Amenities
        $properties->each(function ($property) use ($amenities) {
            $randomAmenities = $amenities->random(rand(3, 8));
            $property->amenities()->attach($randomAmenities->pluck('id'));
        });

        // 8. Create TEST BOOKING untuk chatbot dengan DAILY PRICE CALCULATION
        $testProperty = $properties->where('status', 'available')->first();
        if ($testProperty) {
            $testProperty->update(['status' => 'booked']);

            $startDate = now()->subMonths(2);
            $endDate = now()->addDays(7);
            $durationMonths = 3;

            // HITUNG TOTAL PRICE BERDASARKAN DAILY PRICE × ACTUAL DAYS
            $actualDays = $startDate->diffInDays($endDate);
            $totalPriceByDays = $testProperty->daily_price * $actualDays;

            $testBooking = Booking::create([
                'booking_code' => 'TEST-' . strtoupper(substr(md5(time()), 0, 8)),
                'user_id' => $defaultUser->id,
                'property_id' => $testProperty->id,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'duration_months' => $durationMonths,
                'total_price' => $totalPriceByDays, // PAKAI DAILY CALCULATION
                'status' => 'confirmed',
                'notes' => 'Test booking untuk chatbot reminder - akan habis 7 hari lagi (calculated by daily price)',
            ]);

            $whatsappService = app(\App\Services\WhatsAppService::class);
            $notification = $whatsappService->scheduleBookingReminder($testBooking, 0);

            echo "\n🏂 TEST BOOKING CREATED:\n";
            echo "- Booking Code: " . $testBooking->booking_code . "\n";
            echo "- User: " . $defaultUser->name . " (HP: 6281281176622)\n";
            echo "- Property: " . $testProperty->name . " (" . ucwords(str_replace('_', ' ', $testProperty->class_type)) . ")\n";
            echo "- Daily Price: Rp " . number_format($testProperty->daily_price) . "\n";
            echo "- Monthly Price (30d): Rp " . number_format($testProperty->monthly_price) . "\n";
            echo "- Total Days: " . $actualDays . " hari\n";
            echo "- Total Price: Rp " . number_format($totalPriceByDays) . " (daily × actual days)\n";
            echo "- End Date: " . $endDate->format('d/m/Y') . " (7 hari lagi)\n";
            echo "- Status: " . $testBooking->status . "\n";

            if ($notification) {
                echo "- 📱 ChatBot Notification: CREATED (ID: {$notification->id})\n";
            } else {
                echo "- ❌ ChatBot Notification: FAILED\n";
            }
        }

        echo "\nDatabase seeded successfully!\n";
        echo "Created:\n";
        echo "- Users: " . User::count() . " (Admins: " . User::where('role', User::ROLES['Admin'])->count() . ", Regular: " . User::where('role', User::ROLES['User'])->count() . ")\n";
        echo "- Properties: " . Property::count() . "\n";
        echo "  - Kelas 1 (Premium): " . Property::where('class_type', 'kelas_1')->count() . " properties\n";
        echo "  - Kelas 2 (Menengah): " . Property::where('class_type', 'kelas_2')->count() . " properties\n";
        echo "  - Kelas 3 (Ekonomis): " . Property::where('class_type', 'kelas_3')->count() . " properties\n";
        echo "- Property Images: " . PropertyImage::count() . "\n";
        echo "- Amenities: " . Amenity::count() . "\n";
        echo "- Bookings: " . Booking::count() . "\n";

        // TAMPILKAN SAMPLE PRICING
        echo "\n💰 SAMPLE PRICING BY CLASS:\n";
        $sampleKelas1 = Property::where('class_type', 'kelas_1')->first();
        $sampleKelas2 = Property::where('class_type', 'kelas_2')->first();
        $sampleKelas3 = Property::where('class_type', 'kelas_3')->first();

        if ($sampleKelas1) {
            echo "- Kelas 1: Rp " . number_format($sampleKelas1->daily_price) . "/hari = Rp " . number_format($sampleKelas1->monthly_price) . "/bulan\n";
        }
        if ($sampleKelas2) {
            echo "- Kelas 2: Rp " . number_format($sampleKelas2->daily_price) . "/hari = Rp " . number_format($sampleKelas2->monthly_price) . "/bulan\n";
        }
        if ($sampleKelas3) {
            echo "- Kelas 3: Rp " . number_format($sampleKelas3->daily_price) . "/hari = Rp " . number_format($sampleKelas3->monthly_price) . "/bulan\n";
        }

        echo "\n📱 CHATBOT TEST READY!\n";
        echo "Jalankan command: php artisan chatbot:process\n";
        echo "Atau tunggu scheduler berjalan otomatis setiap 5 menit.\n";
        echo "\n✅ DAILY PRICE SYSTEM ACTIVE!\n";
        echo "- Admin input harga harian\n";
        echo "- Monthly price = daily × 30 (display purpose)\n";
        echo "- Booking calculation = daily × actual days\n";
    }
}