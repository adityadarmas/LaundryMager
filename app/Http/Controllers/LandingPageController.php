<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\LaundrySetting;
use App\Models\Promotion;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    public function __invoke(): View
    {
        $settings = Schema::hasTable('laundry_settings')
            ? LaundrySetting::current()
            : new LaundrySetting([
                'price_per_kg' => 8000,
                'price_per_cm2' => 2.0,
                'shirt_weight_kg' => 0.25,
                'pants_weight_kg' => 0.40,
                'jacket_weight_kg' => 0.60,
                'min_weight_kg' => 1.0,
                'free_delivery_km' => 2.0,
                'delivery_fee_per_km' => 3000,
                'max_delivery_km' => 15.0,
                'avg_speed_kmh' => 25,
                'store_name' => 'Laundry Mager',
                'store_tagline' => 'Jemput ke depan pintu, balik rapi dan wangi.',
                'store_address' => '[Alamat Outlet Laundry Mager, silakan atur di menu Admin]',
                'store_phone' => '0812-3456-7890',
                'store_whatsapp' => '6281234567890',
                'store_email' => 'halo@laundrymager.com',
                'store_hours' => 'Setiap hari, 07.00 - 21.00 WIB',
                'store_latitude' => -7.9666200,
                'store_longitude' => 112.6326320,
            ]);

        $promotions = Schema::hasTable('promotions')
            ? Promotion::active()->get()
            : collect();

        $branches = Schema::hasTable('branches')
            ? Branch::query()
                ->where('is_active', true)
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->orderBy('name')
                ->get(['id', 'code', 'name', 'address', 'phone', 'latitude', 'longitude'])
            : collect();

        $configPayload = [
            'storeName' => $settings->store_name,
            'storeAddress' => $settings->store_address ?? '',
            'storePhone' => $settings->store_phone ?? '',
            'whatsappNumber' => $settings->whatsappNumber(),
            'pricePerKg' => (float) $settings->price_per_kg,
            'pricePerCm2' => (float) $settings->price_per_cm2,
            'shirtWeightKg' => (float) $settings->shirt_weight_kg,
            'pantsWeightKg' => (float) $settings->pants_weight_kg,
            'jacketWeightKg' => (float) $settings->jacket_weight_kg,
            'minWeightKg' => (float) $settings->min_weight_kg,
            'freeDeliveryKm' => (float) $settings->free_delivery_km,
            'deliveryFeePerKm' => (float) $settings->delivery_fee_per_km,
            'maxDeliveryKm' => (float) $settings->max_delivery_km,
            'avgSpeedKmh' => (int) $settings->avg_speed_kmh,
            'defaultBranch' => [
                'id' => null,
                'name' => $settings->store_name.' (Outlet Utama)',
                'address' => $settings->store_address ?? '',
                'phone' => $settings->store_phone ?? '',
                'latitude' => (float) $settings->store_latitude,
                'longitude' => (float) $settings->store_longitude,
            ],
            'branches' => $branches->map(fn (Branch $branch) => [
                'id' => $branch->id,
                'name' => $branch->name,
                'address' => $branch->address ?? '',
                'phone' => $branch->phone ?? '',
                'latitude' => (float) $branch->latitude,
                'longitude' => (float) $branch->longitude,
            ])->values()->all(),
            'promotions' => $promotions->map(fn (Promotion $promo) => [
                'code' => strtoupper($promo->code),
                'title' => $promo->title,
                'discountType' => $promo->discount_type,
                'discountValue' => (float) $promo->discount_value,
                'appliesTo' => $promo->applies_to,
                'minOrderAmount' => (float) $promo->min_order_amount,
                'formattedValue' => $promo->formattedValue(),
            ])->values()->all(),
        ];

        return view('welcome', [
            'settings' => $settings,
            'promotions' => $promotions,
            'branches' => $branches,
            'configPayload' => $configPayload,
        ]);
    }
}
