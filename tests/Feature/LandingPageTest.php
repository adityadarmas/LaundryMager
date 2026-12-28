<?php

use App\Models\Branch;
use App\Models\ContactMessage;
use App\Models\LaundrySetting;
use App\Models\Promotion;

test('landing page displays Laundry Mager sections, active promotions, and admin rates', function () {
    LaundrySetting::create([
        'price_per_kg' => 9500,
        'price_per_cm2' => 2.5,
        'shirt_weight_kg' => 0.30,
        'pants_weight_kg' => 0.45,
        'jacket_weight_kg' => 0.70,
        'min_weight_kg' => 2.0,
        'free_delivery_km' => 3.0,
        'delivery_fee_per_km' => 2500,
        'max_delivery_km' => 12.0,
        'avg_speed_kmh' => 25,
        'store_name' => 'Laundry Mager',
        'store_tagline' => 'Jemput cepat dari rumah Anda.',
        'store_address' => 'Jl. Mawar No. 9, Malang',
        'store_phone' => '0811-2233-4455',
        'store_whatsapp' => '6281122334455',
        'store_email' => 'cs@laundrymager.test',
        'store_hours' => '08.00 - 20.00 WIB',
        'store_latitude' => -7.96,
        'store_longitude' => 112.63,
    ]);

    Promotion::create([
        'code' => 'HEMAT10',
        'title' => 'Diskon 10% Semua Cucian',
        'description' => 'Promo akhir pekan.',
        'discount_type' => 'percentage',
        'discount_value' => 10,
        'applies_to' => 'all',
        'min_order_amount' => 0,
        'is_active' => true,
        'sort_order' => 1,
    ]);

    Promotion::create([
        'code' => 'EXPIRED99',
        'title' => 'Promo Tidak Aktif',
        'description' => 'Tidak boleh tampil.',
        'discount_type' => 'percentage',
        'discount_value' => 99,
        'applies_to' => 'all',
        'min_order_amount' => 0,
        'is_active' => false,
        'sort_order' => 2,
    ]);

    Branch::create([
        'code' => 'CBG-1',
        'name' => 'Cabang Sukun',
        'address' => 'Jl. S. Supriadi',
        'latitude' => -7.99,
        'longitude' => 112.62,
        'is_active' => true,
    ]);

    $response = $this->get('/');

    $response->assertSuccessful()
        ->assertSee('Laundry Mager')
        ->assertSee('9.500')
        ->assertSee('2,5')
        ->assertSee('HEMAT10')
        ->assertDontSee('EXPIRED99')
        ->assertSee('Cabang Sukun')
        ->assertSee('Jl. Mawar No. 9, Malang')
        ->assertSee('pickup-map', false);
});

test('landing page renders honest empty state when there are no active promotions', function () {
    $response = $this->get('/');

    $response->assertSuccessful()
        ->assertSee('Belum ada promo aktif saat ini');
});

test('contact form validates required fields and stores message', function () {
    $this->post('/kontak', [])
        ->assertSessionHasErrors(['name', 'phone', 'message']);

    $response = $this->post('/kontak', [
        'name' => 'Budi Santoso',
        'phone' => '081234567890',
        'email' => 'budi@example.com',
        'service_type' => 'karpet',
        'message' => 'Mohon jemput karpet 200x300 cm besok pagi.',
        'pickup_address' => 'Jl. Ijen No. 5',
        'estimated_distance_km' => 2.4,
        'estimated_total' => 121200,
    ]);

    $response->assertRedirect(route('home').'#kontak')
        ->assertSessionHas('contact_success');

    expect(ContactMessage::count())->toBe(1);
    $message = ContactMessage::first();
    expect($message->name)->toBe('Budi Santoso')
        ->and($message->service_type)->toBe('karpet')
        ->and($message->estimated_total)->toBe(121200.0);
});

test('customer can track order status using order code and phone number', function () {
    $branch = Branch::create([
        'code' => 'CBG-01',
        'name' => 'Laundry Mager Pusat',
        'address' => 'Jl. Raya',
        'is_active' => true,
    ]);

    $order = \App\Models\Order::create([
        'order_code' => 'LM-261228-TEST',
        'branch_id' => $branch->id,
        'customer_name' => 'Siti Aminah',
        'customer_phone' => '081277778888',
        'pickup_address' => 'Jl. Kenanga 3',
        'service_type' => 'baju',
        'status' => \App\Models\Order::STATUS_PROCESSING,
        'price_per_kg' => 8000,
        'price_per_cm2' => 2,
        'actual_weight_kg' => 4,
        'actual_total' => 32000,
    ]);

    $this->get(route('orders.track', [
        'order_code' => 'LM-261228-TEST',
        'phone' => '0812-7777-8888',
    ]))
        ->assertSuccessful()
        ->assertSee('LM-261228-TEST')
        ->assertSee('Sedang Dicuci')
        ->assertSee('32.000');

    $this->get(route('orders.track', [
        'order_code' => 'LM-261228-TEST',
        'phone' => '081200000000',
    ]))
        ->assertSuccessful()
        ->assertSee('tidak ditemukan');
});
