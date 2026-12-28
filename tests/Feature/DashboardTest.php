<?php

use App\Models\Branch;
use App\Models\ContactMessage;
use App\Models\LaundrySetting;
use App\Models\Promotion;
use App\Models\Role;
use App\Models\User;

function makeDashboardUser(string $roleName): User
{
    $role = Role::firstOrCreate(
        ['name' => $roleName],
        ['display_name' => ucfirst(str_replace('_', ' ', $roleName))]
    );

    $user = User::factory()->create(['is_active' => true]);
    $user->roles()->attach($role->id);

    return $user;
}

test('owner dashboard renders real rates, operational counts, recent messages, and active promos', function () {
    $owner = makeDashboardUser('owner');

    LaundrySetting::create([
        'price_per_kg' => 8500,
        'price_per_cm2' => 2.25,
        'shirt_weight_kg' => 0.25,
        'pants_weight_kg' => 0.40,
        'jacket_weight_kg' => 0.60,
        'min_weight_kg' => 1.0,
        'free_delivery_km' => 2.0,
        'delivery_fee_per_km' => 3000,
        'max_delivery_km' => 15.0,
        'avg_speed_kmh' => 25,
        'store_name' => 'Laundry Mager',
        'store_tagline' => 'Jemput cepat.',
        'store_latitude' => -7.96,
        'store_longitude' => 112.63,
    ]);

    Promotion::create([
        'code' => 'OWNERPROMO',
        'title' => 'Promo Khusus Owner Check',
        'description' => 'Diskon 15%.',
        'discount_type' => 'percentage',
        'discount_value' => 15,
        'applies_to' => 'all',
        'min_order_amount' => 0,
        'is_active' => true,
        'sort_order' => 1,
    ]);

    Branch::create([
        'code' => 'OUT-01',
        'name' => 'Outlet Utama',
        'address' => 'Jl. Raya 1',
        'is_active' => true,
    ]);

    ContactMessage::create([
        'name' => 'Rina Wijaya',
        'phone' => '081299998888',
        'service_type' => 'baju',
        'message' => 'Mohon jemput 10 potong baju sore ini.',
        'estimated_total' => 21250,
        'is_read' => false,
    ]);

    $response = $this->actingAs($owner)->get(route('dashboard'));

    $response->assertSuccessful()
        ->assertSee('8.500')
        ->assertSee('2,25')
        ->assertSee('Rekap Grafik Perolehan Total')
        ->assertSee('Rina Wijaya')
        ->assertSee('Cabang Aktif')
        ->assertSee('Manajemen Karyawan')
        ->assertSee('Atur Tarif');
});

test('non-manager role sees restricted staff dashboard view', function () {
    $kasir = makeDashboardUser('kasir');

    $response = $this->actingAs($kasir)->get(route('dashboard'));

    $response->assertSuccessful()
        ->assertSee('Akun staf')
        ->assertDontSee('Kartu tarif aktif')
        ->assertDontSee('Cabang Aktif');
});
