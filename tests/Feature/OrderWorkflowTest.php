<?php

use App\Models\Branch;
use App\Models\LaundrySetting;
use App\Models\Order;
use App\Models\OrderNotification;
use App\Models\Role;
use App\Models\User;
use App\Models\UserBranchRole;

function seedRole(string $name): Role
{
    return Role::firstOrCreate(
        ['name' => $name],
        ['display_name' => ucfirst(str_replace('_', ' ', $name))]
    );
}

function makeBranchUser(Branch $branch, string $roleName): User
{
    $role = seedRole($roleName);
    $user = User::factory()->create(['is_active' => true]);
    UserBranchRole::create([
        'user_id' => $user->id,
        'branch_id' => $branch->id,
        'role_id' => $role->id,
        'is_primary' => true,
    ]);

    return $user;
}

test('full order lifecycle: branch creates, courier notified, deadline claim, remeasure, receipt, ready, dispatch, complete, and revenue chart', function () {
    $ownerRole = seedRole('owner');
    $owner = User::factory()->create(['is_active' => true]);
    $owner->roles()->attach($ownerRole->id);

    $branchA = Branch::create(['code' => 'CBG-A', 'name' => 'Cabang A', 'address' => 'Jl. A', 'is_active' => true]);
    $branchB = Branch::create(['code' => 'CBG-B', 'name' => 'Cabang B', 'address' => 'Jl. B', 'is_active' => true]);

    $adminA = makeBranchUser($branchA, 'admin_cabang');
    $courierA1 = makeBranchUser($branchA, 'kurir');
    $courierA2 = makeBranchUser($branchA, 'kurir');
    $courierB = makeBranchUser($branchB, 'kurir');

    // 1. Owner mengatur batas maksimal waktu penjemputan = 45 menit, tarif 10.000/kg & 2/cm2
    LaundrySetting::create([
        'price_per_kg' => 10000,
        'price_per_cm2' => 2,
        'shirt_weight_kg' => 0.25,
        'pants_weight_kg' => 0.40,
        'jacket_weight_kg' => 0.60,
        'min_weight_kg' => 1.0,
        'free_delivery_km' => 2.0,
        'delivery_fee_per_km' => 3000,
        'max_delivery_km' => 15.0,
        'avg_speed_kmh' => 25,
        'courier_pickup_deadline_minutes' => 45,
        'store_name' => 'Laundry Mager',
        'store_tagline' => 'Jemput cepat.',
        'store_latitude' => -7.96,
        'store_longitude' => 112.63,
    ]);

    // Admin cabang tidak boleh mengubah batas waktu jemput owner
    $this->actingAs($adminA)->put(route('admin.settings.update'), [
        'price_per_kg' => 10000,
        'price_per_cm2' => 2,
        'shirt_weight_kg' => 0.25,
        'pants_weight_kg' => 0.40,
        'jacket_weight_kg' => 0.60,
        'min_weight_kg' => 1.0,
        'free_delivery_km' => 2.0,
        'delivery_fee_per_km' => 3000,
        'max_delivery_km' => 15.0,
        'avg_speed_kmh' => 25,
        'courier_pickup_deadline_minutes' => 99,
        'store_name' => 'Laundry Mager',
        'store_tagline' => 'Jemput cepat.',
        'store_latitude' => -7.96,
        'store_longitude' => 112.63,
    ])->assertRedirect(route('admin.settings.edit'));

    expect(LaundrySetting::first()->courier_pickup_deadline_minutes)->toBe(45);

    // 2. Admin cabang menerima pesanan tanpa memilih kurir spesifik -> notifikasi ke semua kurir Cabang A (bukan Cabang B)
    $this->actingAs($adminA)->post(route('branch.orders.store'), [
        'branch_id' => $branchA->id,
        'customer_name' => 'Dewi Lestari',
        'customer_phone' => '081233334444',
        'pickup_address' => 'Jl. Melati No. 12',
        'distance_km' => 3.0, // paid 1 km x 3000 = 3000
        'service_type' => 'keduanya',
        'estimated_weight_kg' => 2.0,
        'estimated_area_cm2' => 10000,
    ])->assertRedirect();

    $order = Order::firstOrFail();
    expect($order->pickup_deadline_minutes)->toBe(45)
        ->and($order->delivery_fee)->toBe(3000.0)
        ->and(OrderNotification::where('user_id', $courierA1->id)->count())->toBe(1)
        ->and(OrderNotification::where('user_id', $courierA2->id)->count())->toBe(1)
        ->and(OrderNotification::where('user_id', $courierB->id)->count())->toBe(0);

    // 3. Kurir A1 menerima pesanan -> deadline tercatat 45 menit, Kurir A2 ditolak
    $this->actingAs($courierA1)->post(route('courier.orders.accept', $order))
        ->assertRedirect(route('courier.orders.show', $order));

    $order->refresh();
    expect($order->status)->toBe(Order::STATUS_PICKING_UP)
        ->and($order->assigned_courier_id)->toBe($courierA1->id)
        ->and($order->pickup_deadline_at)->not->toBeNull();

    $this->actingAs($courierA2)->post(route('courier.orders.accept', $order))
        ->assertRedirect(route('courier.orders.index'))
        ->assertSessionHasErrors('order');

    // 4. Kurir A1 mengukur ulang: 3 kg baju (30.000) + 100x200 cm karpet (20.000 cm2 x 2 = 40.000) + ongkir 3.000 = 73.000
    $this->actingAs($courierA1)->post(route('courier.orders.remeasure', $order), [
        'actual_weight_kg' => 3.0,
        'actual_carpet_length_cm' => 100,
        'actual_carpet_width_cm' => 200,
        'measurement_notes' => 'Karpet tipis biru',
    ])->assertRedirect(route('courier.orders.show', $order));

    $order->refresh();
    expect($order->status)->toBe(Order::STATUS_PROCESSING)
        ->and($order->actual_area_cm2)->toBe(20000.0)
        ->and($order->actual_total)->toBe(73000.0);

    // Nota thermal dan link WhatsApp dapat dibuka
    $this->actingAs($courierA1)->get(route('orders.receipt', $order))
        ->assertSuccessful()
        ->assertSee('73.000')
        ->assertSee('Cetak Thermal')
        ->assertSee('wa.me/6281233334444');

    // 5. Kurir belum boleh menyelesaikan pesanan sebelum admin cabang ubah ke diantar_kurir
    $this->actingAs($courierA1)->post(route('courier.orders.complete', $order), [
        'received_by_name' => 'Dewi Lestari',
    ])->assertSessionHasErrors('order');

    // 6. Admin cabang ubah status -> Cucian Selesai -> Diantar Kurir
    $this->actingAs($adminA)->patch(route('branch.orders.ready', $order))->assertRedirect();
    expect($order->fresh()->status)->toBe(Order::STATUS_READY);

    $this->actingAs($adminA)->patch(route('branch.orders.dispatch', $order))->assertRedirect();
    expect($order->fresh()->status)->toBe(Order::STATUS_DELIVERING);

    // 7. Kurir menyelesaikan pesanan setelah diterima pelanggan
    $this->actingAs($courierA1)->post(route('courier.orders.complete', $order), [
        'received_by_name' => 'Dewi Lestari',
        'delivery_note' => 'Diterima di teras.',
    ])->assertRedirect(route('courier.orders.show', $order));

    expect($order->fresh()->status)->toBe(Order::STATUS_COMPLETED)
        ->and($order->fresh()->received_by_name)->toBe('Dewi Lestari');

    // 8. Rekap grafik perolehan tampil di dashboard Owner & Admin Cabang
    $this->actingAs($owner)->get(route('dashboard'))
        ->assertSuccessful()
        ->assertSee('Rekap Grafik Perolehan Total')
        ->assertSee('73.000')
        ->assertSee('Cabang A');

    $this->actingAs($adminA)->get(route('dashboard'))
        ->assertSuccessful()
        ->assertSee('Rekap Grafik Perolehan Cabang')
        ->assertSee('73.000');
});

test('owner can manage branch employees while admin cabang is forbidden', function () {
    $ownerRole = seedRole('owner');
    seedRole('kurir');
    $owner = User::factory()->create(['is_active' => true]);
    $owner->roles()->attach($ownerRole->id);

    $branch = Branch::create(['code' => 'CBG-1', 'name' => 'Cabang Utama', 'address' => 'Jl. 1', 'is_active' => true]);
    $admin = makeBranchUser($branch, 'admin_cabang');

    $this->actingAs($admin)->get(route('owner.employees.index'))->assertForbidden();

    $this->actingAs($owner)->post(route('owner.employees.store'), [
        'name' => 'Andi Kurir',
        'email' => 'andi.kurir@laundrymager.test',
        'phone' => '081200009999',
        'password' => 'Password123!',
        'branch_id' => $branch->id,
        'role_name' => 'kurir',
        'is_active' => 1,
    ])->assertRedirect(route('owner.employees.index'));

    $employee = User::where('email', 'andi.kurir@laundrymager.test')->firstOrFail();
    expect($employee->hasBranchRole($branch->id, 'kurir'))->toBeTrue();

    $this->actingAs($owner)->delete(route('owner.employees.destroy', $employee))
        ->assertRedirect(route('owner.employees.index'));

    expect(User::where('email', 'andi.kurir@laundrymager.test')->exists())->toBeFalse();
});
