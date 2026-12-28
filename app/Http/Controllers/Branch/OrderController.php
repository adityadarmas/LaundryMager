<?php

namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\ContactMessage;
use App\Models\LaundrySetting;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderNotificationService $notifications,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $allowedBranchIds = $this->resolveBranchIds($user);

        $query = Order::query()
            ->with(['branch', 'courier'])
            ->latest();

        if ($allowedBranchIds !== null) {
            $query->whereIn('branch_id', $allowedBranchIds ?: [0]);
        }

        if ($request->filled('status')) {
            $query->where('status', (string) $request->input('status'));
        }

        if ($request->filled('branch_id') && $user->hasGlobalRole('owner')) {
            $query->where('branch_id', $request->integer('branch_id'));
        }

        $orders = $query->paginate(12)->withQueryString();
        $branches = $allowedBranchIds === null
            ? Branch::query()->orderBy('name')->get()
            : Branch::query()->whereIn('id', $allowedBranchIds ?: [0])->orderBy('name')->get();

        return view('branch.orders.index', compact('orders', 'branches'));
    }

    public function create(Request $request): View
    {
        $user = $request->user();
        $allowedBranchIds = $this->resolveBranchIds($user);

        $branches = $allowedBranchIds === null
            ? Branch::query()->where('is_active', true)->orderBy('name')->get()
            : Branch::query()->where('is_active', true)->whereIn('id', $allowedBranchIds ?: [0])->orderBy('name')->get();

        $couriersByBranch = [];
        foreach ($branches as $branch) {
            $couriersByBranch[$branch->id] = $branch->activeCouriers()
                ->map(fn (User $c) => ['id' => $c->id, 'name' => $c->name])
                ->values()
                ->all();
        }

        $setting = LaundrySetting::current();
        $contactMessage = null;
        if ($request->filled('contact_message_id')) {
            $contactMessage = ContactMessage::query()->find($request->integer('contact_message_id'));
        }

        return view('branch.orders.create', compact('branches', 'couriersByBranch', 'setting', 'contactMessage'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $allowedBranchIds = $this->resolveBranchIds($user);

        $validated = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'assigned_courier_id' => ['nullable', 'exists:users,id'],
            'contact_message_id' => ['nullable', 'exists:contact_messages,id'],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'pickup_address' => ['required', 'string', 'max:600'],
            'distance_km' => ['nullable', 'numeric', 'min:0', 'max:200'],
            'service_type' => ['required', Rule::in(['baju', 'karpet', 'keduanya'])],
            'estimated_weight_kg' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'estimated_area_cm2' => ['nullable', 'numeric', 'min:0', 'max:10000000'],
            'discount_amount' => ['nullable', 'numeric', 'min:0', 'max:10000000'],
            'promo_code' => ['nullable', 'string', 'max:40'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($allowedBranchIds !== null && ! in_array((int) $validated['branch_id'], $allowedBranchIds, true)) {
            abort(403, 'Anda tidak memiliki akses ke cabang ini.');
        }

        if (! empty($validated['assigned_courier_id'])) {
            $validCourier = User::query()
                ->where('id', $validated['assigned_courier_id'])
                ->where('is_active', true)
                ->whereHas('branchRoles', fn ($q) => $q
                    ->where('branch_id', $validated['branch_id'])
                    ->whereHas('role', fn ($r) => $r->where('name', 'kurir')))
                ->exists();

            if (! $validCourier) {
                return back()->withInput()->withErrors(['assigned_courier_id' => 'Kurir yang dipilih tidak bertugas di cabang ini.']);
            }
        }

        $setting = LaundrySetting::current();
        $distance = (float) ($validated['distance_km'] ?? 0);
        $paidKm = max(0, $distance - $setting->free_delivery_km);
        $deliveryFee = round($paidKm * $setting->delivery_fee_per_km);
        $estWeight = (float) ($validated['estimated_weight_kg'] ?? 0);
        $estArea = (float) ($validated['estimated_area_cm2'] ?? 0);
        $discount = (float) ($validated['discount_amount'] ?? 0);

        $estSubtotal = ($estWeight * $setting->price_per_kg) + ($estArea * $setting->price_per_cm2);
        $estTotal = max(0, $estSubtotal + $deliveryFee - $discount);

        $order = DB::transaction(function () use ($validated, $user, $setting, $distance, $deliveryFee, $estWeight, $estArea, $discount, $estTotal) {
            $order = Order::create([
                'order_code' => Order::generateCode(),
                'branch_id' => $validated['branch_id'],
                'created_by' => $user->id,
                'assigned_courier_id' => $validated['assigned_courier_id'] ?? null,
                'contact_message_id' => $validated['contact_message_id'] ?? null,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'pickup_address' => $validated['pickup_address'],
                'distance_km' => $distance,
                'service_type' => $validated['service_type'],
                'status' => Order::STATUS_WAITING_COURIER,
                'price_per_kg' => $setting->price_per_kg,
                'price_per_cm2' => $setting->price_per_cm2,
                'delivery_fee' => $deliveryFee,
                'discount_amount' => $discount,
                'promo_code' => $validated['promo_code'] ?? null,
                'estimated_weight_kg' => $estWeight,
                'estimated_area_cm2' => $estArea,
                'estimated_total' => $estTotal,
                'pickup_deadline_minutes' => $setting->courier_pickup_deadline_minutes ?? 30,
                'admin_notes' => $validated['admin_notes'] ?? null,
            ]);

            if (! empty($validated['contact_message_id'])) {
                ContactMessage::query()->whereKey($validated['contact_message_id'])->update(['is_read' => true]);
            }

            $order->load('branch');

            $this->notifications->notifyBranchCouriers(
                $order,
                'new_pickup',
                'Pesanan jemput baru: '.$order->order_code,
                sprintf(
                    'Pelanggan %s (%s) di %s. Batas jemput %d menit setelah diterima.',
                    $order->customer_name,
                    $order->serviceLabel(),
                    $order->pickup_address,
                    $order->pickup_deadline_minutes
                )
            );

            return $order;
        });

        return redirect()
            ->route('branch.orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat dan notifikasi telah dikirim ke kurir cabang.');
    }

    public function show(Request $request, Order $order): View
    {
        $this->authorizeBranchAccess($request->user(), $order);

        $order->load(['branch', 'courier', 'creator']);
        $couriers = $order->branch->activeCouriers();

        return view('branch.orders.show', compact('order', 'couriers'));
    }

    public function assignCourier(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeBranchAccess($request->user(), $order);

        $validated = $request->validate([
            'assigned_courier_id' => ['required', 'exists:users,id'],
        ]);

        $validCourier = $order->branch->activeCouriers()->contains('id', (int) $validated['assigned_courier_id']);
        if (! $validCourier) {
            return back()->withErrors(['assigned_courier_id' => 'Kurir tersebut bukan kurir aktif di cabang ini.']);
        }

        $order->update(['assigned_courier_id' => $validated['assigned_courier_id']]);

        $this->notifications->notifyBranchCouriers(
            $order,
            $order->status === Order::STATUS_DELIVERING ? 'ready_delivery' : 'new_pickup',
            'Penugasan pesanan: '.$order->order_code,
            'Anda dipilih Admin Cabang untuk menangani pesanan '.$order->customer_name.'.'
        );

        return back()->with('success', 'Kurir berhasil dipilih dan diberi notifikasi.');
    }

    public function markReady(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeBranchAccess($request->user(), $order);

        if (! in_array($order->status, [Order::STATUS_PROCESSING, Order::STATUS_PICKING_UP], true)) {
            return back()->withErrors(['status' => 'Status pesanan tidak dapat diubah ke Cucian Selesai dari status saat ini.']);
        }

        $order->update([
            'status' => Order::STATUS_READY,
            'laundry_ready_at' => now(),
        ]);

        return back()->with('success', 'Status cucian diubah menjadi Cucian Selesai (siap diantar).');
    }

    public function dispatchDelivery(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeBranchAccess($request->user(), $order);

        if ($order->status !== Order::STATUS_READY) {
            return back()->withErrors(['status' => 'Ubah status menjadi Cucian Selesai terlebih dahulu sebelum diantar kurir.']);
        }

        $validated = $request->validate([
            'assigned_courier_id' => ['nullable', 'exists:users,id'],
        ]);

        if (! empty($validated['assigned_courier_id'])) {
            $validCourier = $order->branch->activeCouriers()->contains('id', (int) $validated['assigned_courier_id']);
            if (! $validCourier) {
                return back()->withErrors(['assigned_courier_id' => 'Kurir yang dipilih tidak aktif di cabang ini.']);
            }
            $order->assigned_courier_id = $validated['assigned_courier_id'];
        }

        $order->status = Order::STATUS_DELIVERING;
        $order->out_for_delivery_at = now();
        $order->save();

        $this->notifications->notifyBranchCouriers(
            $order,
            'ready_delivery',
            'Cucian siap diantar: '.$order->order_code,
            sprintf('Antar pesanan %s ke %s. Konfirmasi selesai setelah diterima pelanggan.', $order->customer_name, $order->pickup_address)
        );

        return back()->with('success', 'Status diubah menjadi Diantar Kurir dan notifikasi pengantaran telah dikirim.');
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeBranchAccess($request->user(), $order);

        if ($order->status === Order::STATUS_COMPLETED) {
            return back()->withErrors(['status' => 'Pesanan yang sudah selesai tidak dapat dibatalkan.']);
        }

        $order->update(['status' => Order::STATUS_CANCELLED]);

        return back()->with('success', 'Pesanan telah dibatalkan.');
    }

    /**
     * @return array<int, int>|null null berarti owner (semua cabang)
     */
    private function resolveBranchIds(User $user): ?array
    {
        if ($user->hasGlobalRole('owner')) {
            return null;
        }

        return $user->branchIdsForRole('admin_cabang');
    }

    private function authorizeBranchAccess(User $user, Order $order): void
    {
        if ($user->hasGlobalRole('owner')) {
            return;
        }

        $allowed = $user->branchIdsForRole('admin_cabang');
        if (! in_array($order->branch_id, $allowed, true)) {
            abort(403, 'Anda tidak berwenang mengakses pesanan cabang lain.');
        }
    }
}
