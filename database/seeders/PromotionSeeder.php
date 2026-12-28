<?php

namespace Database\Seeders;

use App\Models\Promotion;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        $promos = [
            [
                'code' => 'MAGERBARU20',
                'title' => 'Potongan 20% Order Pertama',
                'description' => 'Khusus pelanggan baru untuk layanan cuci baju atau karpet tanpa batas minimum.',
                'discount_type' => 'percentage',
                'discount_value' => 20,
                'applies_to' => 'all',
                'min_order_amount' => 0,
                'valid_until' => null,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'code' => 'GRATISJEMPUT',
                'title' => 'Gratis Biaya Jemput Antar',
                'description' => 'Bebas ongkir penjemputan dalam area layanan untuk pesanan minimal Rp 30.000.',
                'discount_type' => 'free_delivery',
                'discount_value' => 0,
                'applies_to' => 'ongkir',
                'min_order_amount' => 30000,
                'valid_until' => null,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'code' => 'KARPETBERSIH15',
                'title' => 'Hemat 15% Cuci Karpet',
                'description' => 'Berlaku untuk pesanan cuci karpet berdasarkan luas cm2 dengan minimal tagihan Rp 50.000.',
                'discount_type' => 'percentage',
                'discount_value' => 15,
                'applies_to' => 'karpet',
                'min_order_amount' => 50000,
                'valid_until' => null,
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($promos as $promo) {
            Promotion::updateOrCreate(
                ['code' => $promo['code']],
                $promo
            );
        }
    }
}
