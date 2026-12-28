<?php

namespace Database\Seeders;

use App\Models\LaundrySetting;
use Illuminate\Database\Seeder;

class LaundrySettingSeeder extends Seeder
{
    public function run(): void
    {
        LaundrySetting::firstOrCreate(
            ['id' => 1],
            [
                'price_per_kg' => 8000,
                'price_per_cm2' => 2.0000,
                'shirt_weight_kg' => 0.250,
                'pants_weight_kg' => 0.400,
                'jacket_weight_kg' => 0.600,
                'min_weight_kg' => 1.00,
                'free_delivery_km' => 2.00,
                'delivery_fee_per_km' => 3000,
                'max_delivery_km' => 15.00,
                'avg_speed_kmh' => 25,
                'courier_pickup_deadline_minutes' => 30,
                'store_name' => 'Laundry Mager',
                'store_tagline' => 'Jemput ke depan pintu, balik rapi dan wangi.',
                'store_address' => 'Jl. Soekarno Hatta No. 12, Malang (contoh alamat, ubah dari panel Admin)',
                'store_phone' => '0812-3456-7890',
                'store_whatsapp' => '6281234567890',
                'store_email' => 'halo@laundrymager.com',
                'store_hours' => 'Setiap hari, 07.00 - 21.00 WIB',
                'store_latitude' => -7.9666200,
                'store_longitude' => 112.6326320,
            ]
        );
    }
}
