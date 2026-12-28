<?php

use App\Models\LaundrySetting;
use App\Models\Promotion;
use App\Models\Role;
use App\Models\User;

function createUserWithRole(string $roleName): User
{
    $role = Role::firstOrCreate(
        ['name' => $roleName],
        ['display_name' => ucfirst(str_replace('_', ' ', $roleName))]
    );

    $user = User::factory()->create(['is_active' => true]);
    $user->roles()->attach($role->id);

    return $user;
}

test('admin cabang and owner can update price per kg and price per cm2', function (string $role) {
    $user = createUserWithRole($role);

    $response = $this->actingAs($user)->put(route('admin.settings.update'), [
        'price_per_kg' => 10000,
        'price_per_cm2' => 3.5,
        'shirt_weight_kg' => 0.25,
        'pants_weight_kg' => 0.40,
        'jacket_weight_kg' => 0.60,
        'min_weight_kg' => 1.5,
        'free_delivery_km' => 2.5,
        'delivery_fee_per_km' => 3500,
        'max_delivery_km' => 20,
        'avg_speed_kmh' => 30,
        'store_name' => 'Laundry Mager',
        'store_tagline' => 'Bersih tanpa keluar rumah.',
        'store_address' => 'Jl. Veteran No. 1',
        'store_phone' => '0812-0000-1111',
        'store_whatsapp' => '6281200001111',
        'store_email' => 'admin@laundrymager.test',
        'store_hours' => '07.00 - 21.00 WIB',
        'store_latitude' => -7.95,
        'store_longitude' => 112.61,
    ]);

    $response->assertRedirect(route('admin.settings.edit'));

    $setting = LaundrySetting::first();
    expect($setting)->not->toBeNull()
        ->and($setting->price_per_kg)->toBe(10000.0)
        ->and($setting->price_per_cm2)->toBe(3.5);

    $this->get('/')
        ->assertSuccessful()
        ->assertSee('10.000')
        ->assertSee('3,5');
})->with(['owner', 'admin_cabang']);

test('kasir cannot access admin settings or promotions', function () {
    $kasir = createUserWithRole('kasir');

    $this->actingAs($kasir)->get(route('admin.settings.edit'))->assertForbidden();
    $this->actingAs($kasir)->get(route('admin.promotions.index'))->assertForbidden();
    $this->actingAs($kasir)->get(route('admin.messages.index'))->assertForbidden();
});

test('admin can create, update, and delete promotions', function () {
    $owner = createUserWithRole('owner');

    $this->actingAs($owner)->post(route('admin.promotions.store'), [
        'code' => 'karpet25',
        'title' => 'Diskon Karpet 25%',
        'description' => 'Potongan cuci karpet.',
        'discount_type' => 'percentage',
        'discount_value' => 25,
        'applies_to' => 'karpet',
        'min_order_amount' => 40000,
        'sort_order' => 1,
        'is_active' => 1,
    ])->assertRedirect(route('admin.promotions.index'));

    $promo = Promotion::first();
    expect($promo)->not->toBeNull()
        ->and($promo->code)->toBe('KARPET25');

    $this->actingAs($owner)->put(route('admin.promotions.update', $promo), [
        'code' => 'KARPET25',
        'title' => 'Diskon Karpet Diperbarui',
        'description' => 'Potongan cuci karpet.',
        'discount_type' => 'percentage',
        'discount_value' => 30,
        'applies_to' => 'karpet',
        'min_order_amount' => 40000,
        'sort_order' => 1,
        'is_active' => 1,
    ])->assertRedirect(route('admin.promotions.index'));

    expect($promo->fresh()->discount_value)->toBe(30.0);

    $this->actingAs($owner)->delete(route('admin.promotions.destroy', $promo))
        ->assertRedirect(route('admin.promotions.index'));

    expect(Promotion::count())->toBe(0);
});
