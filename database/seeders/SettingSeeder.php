<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General
            [
                'key' => 'site_name',
                'value' => 'SIM Kost & Kontrakan',
                'group' => 'general',
                'description' => 'Nama aplikasi atau situs web.',
            ],
            [
                'key' => 'site_description',
                'value' => 'Sistem Informasi Manajemen Persewaan Kost dan Rumah Kontrakan yang modern dan mudah digunakan.',
                'group' => 'general',
                'description' => 'Deskripsi singkat aplikasi.',
            ],
            [
                'key' => 'site_logo',
                'value' => null,
                'group' => 'general',
                'description' => 'Logo aplikasi.',
            ],

            // Contact
            [
                'key' => 'contact_email',
                'value' => 'admin@simkost.com',
                'group' => 'contact',
                'description' => 'Email kontak utama.',
            ],
            [
                'key' => 'contact_phone',
                'value' => '081234567890',
                'group' => 'contact',
                'description' => 'Nomor telepon kontak.',
            ],
            [
                'key' => 'address',
                'value' => 'Jl. Merdeka No. 123, Jakarta, Indonesia',
                'group' => 'contact',
                'description' => 'Alamat fisik kantor atau usaha.',
            ],

            // Booking
            [
                'key' => 'min_booking_duration',
                'value' => '1',
                'group' => 'booking',
                'description' => 'Durasi pemesanan minimum (bulan).',
            ],
            [
                'key' => 'max_booking_duration',
                'value' => '24',
                'group' => 'booking',
                'description' => 'Durasi pemesanan maksimum (bulan).',
            ],
            [
                'key' => 'booking_confirmation_time',
                'value' => '24',
                'group' => 'booking',
                'description' => 'Batas waktu konfirmasi pembayaran (jam).',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
