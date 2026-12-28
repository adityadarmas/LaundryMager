<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaundrySetting extends Model
{
    protected $fillable = [
        'price_per_kg',
        'price_per_cm2',
        'shirt_weight_kg',
        'pants_weight_kg',
        'jacket_weight_kg',
        'min_weight_kg',
        'free_delivery_km',
        'delivery_fee_per_km',
        'max_delivery_km',
        'avg_speed_kmh',
        'courier_pickup_deadline_minutes',
        'store_name',
        'store_tagline',
        'store_address',
        'store_phone',
        'store_whatsapp',
        'store_email',
        'store_hours',
        'store_latitude',
        'store_longitude',
    ];

    protected function casts(): array
    {
        return [
            'price_per_kg' => 'float',
            'price_per_cm2' => 'float',
            'shirt_weight_kg' => 'float',
            'pants_weight_kg' => 'float',
            'jacket_weight_kg' => 'float',
            'min_weight_kg' => 'float',
            'free_delivery_km' => 'float',
            'delivery_fee_per_km' => 'float',
            'max_delivery_km' => 'float',
            'avg_speed_kmh' => 'integer',
            'courier_pickup_deadline_minutes' => 'integer',
            'store_latitude' => 'float',
            'store_longitude' => 'float',
        ];
    }

    /**
     * Kembalikan pengaturan aktif atau nilai default aman jika tabel belum diisi.
     */
    public static function current(): self
    {
        $defaults = [
            'price_per_kg' => 8000.0,
            'price_per_cm2' => 2.0,
            'shirt_weight_kg' => 0.25,
            'pants_weight_kg' => 0.40,
            'jacket_weight_kg' => 0.60,
            'min_weight_kg' => 1.0,
            'free_delivery_km' => 2.0,
            'delivery_fee_per_km' => 3000.0,
            'max_delivery_km' => 15.0,
            'avg_speed_kmh' => 25,
            'courier_pickup_deadline_minutes' => 30,
            'store_name' => 'Laundry Mager',
            'store_tagline' => 'Jemput ke depan pintu, balik rapi dan wangi.',
            'store_address' => '[Alamat Outlet Laundry Mager, silakan atur di menu Admin]',
            'store_phone' => '0812-3456-7890',
            'store_whatsapp' => '6281234567890',
            'store_email' => 'halo@laundrymager.com',
            'store_hours' => 'Setiap hari, 07.00 - 21.00 WIB',
            'store_latitude' => -7.9666200,
            'store_longitude' => 112.6326320,
        ];

        return static::query()->first() ?? new self($defaults);
    }

    public function whatsappNumber(): string
    {
        $digits = preg_replace('/\D+/', '', (string) ($this->store_whatsapp ?? ''));

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        return $digits;
    }
}
