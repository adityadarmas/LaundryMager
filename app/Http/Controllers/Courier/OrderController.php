<?php

namespace App\Http\Controllers\Courier;

use App\Http\Controllers\Controller;
use App\Models\LaundrySetting;
use App\Models\Order;
use App\Models\OrderNotification;
use App\Models\User;
use App\Services\OrderNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderNotificationService $notifications,
    ) {}

    public function index(Request $request): View
    {
        $courier = $request->user();
        $branchIds = $courier->branchIdsForRole('kurir');

        $unreadNotifications = OrderNotification::query()
            ->where('user_id', $courier->id)
            ->whereNull('read_at')
            ->with('order')
            ->latest()
            ->limit(10)
            ->get();

        $availableOrders = Order::query()
            ->with('branch')
            ->whereIn('branch_id', $branchIds ?: [0])
            ->where('status', Order::STATUS_WAITING_COURIER)
            ->where(function ($q) use ($courier) {
                $q->whereNull('assigned_courier_id')
                    ->orWhere('assigned_courier_id', $courier->id);
            })
            ->latest()
            ->get();

        $activeOrders = Order::query()
            ->with('branch')
            ->whereIn('branch_id', $branchIds ?: [0])
            ->whereIn('status', [Order::STATUS_PICKING_UP, Order::STATUS_PROCESSING, Order::STATUS_READY, Order::STATUS_DELIVERING])
            ->where(function ($q) use ($courier) {
                $q->where('assigned_courier_id', $courier->id)
                    ->orWhere(function ($sub) {
                        $sub->where('status', Order::STATUS_DELIVERING)
                            ->whereNull('assigned_courier_id');
                    });
            })
            ->latest()
            ->get();

        $completedOrders = Order::query()
            ->with('branch')
            ->where('assigned_courier_id', $courier->id)
            ->where('status', Order::STATUS_COMPLETED)
            ->latest('delivered_at')
            ->limit(10)
            ->get();

        return view('courier.orders.index', compact(
            'unreadNotifications',
            'availableOrders',
            'activeOrders',
            'completedOrders'
        ));
    }

    public function show(Request $request, Order $order): View
    {
        $this->authorizeCourierAccess($request->user(), $order);

        $order->load(['branch', 'courier']);
        $setting = LaundrySetting::current();

        return view('courier.orders.show', compact('order', 'setting'));
    }

    public function accept(Request $request, Order $order): RedirectResponse
    {
        $courier = $request->user();
        $branchIds = $courier->branchIdsForRole('kurir');

        if (! in_array($order->branch_id, $branchIds, true)) {
            abort(403, 'Pesanan ini berada di luar cabang tugas Anda.');
        }

        $accepted = DB::transaction(function () use ($order, $courier) {
            /** @var Order $locked */
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== Order::STATUS_WAITING_COURIER) {
                return false;
            }

            if ($locked->assigned_courier_id !== null && $locked->assigned_courier_id !== $courier->id) {
                return false;
            }

            $minutes = max(5, (int) ($locked->pickup_deadline_minutes ?: LaundrySetting::current()->courier_pickup_deadline_minutes));
            $acceptedAt = now();

            $locked->update([
                'assigned_courier_id' => $courier->id,
                'status' => Order::STATUS_PICKING_UP,
                'accepted_at' => $acceptedAt,
                'pickup_deadline_at' => $acceptedAt->copy()->addMinutes($minutes),
            ]);

            // Tandai notifikasi order ini sudah terbaca untuk semua kurir cabang agar tidak membingungkan
            $this->notifications->markOrderNotificationsRead($locked);

            return true;
        });

        if (! $accepted) {
            return redirect()
                ->route('courier.orders.index')
                ->withErrors(['order' => 'Pesanan ini sudah diterima kurir lain atau tidak lagi menunggu penjemputan.']);
        }

        return redirect()
            ->route('courier.orders.show', $order)
            ->with('success', 'Pesanan diterima. Segera menuju titik penjemputan sebelum batas waktu habis.');
    }

    public function remeasure(Request $request, Order $order): RedirectResponse
    {
        $courier = $request->user();
        $this->authorizeCourierAccess($courier, $order);

        if ($order->assigned_courier_id !== $courier->id) {
            return back()->withErrors(['order' => 'Terima pesanan ini terlebih dahulu sebelum menyimpan hasil ukur ulang.']);
        }

        if (! in_array($order->status, [Order::STATUS_PICKING_UP, Order::STATUS_PROCESSING], true)) {
            return back()->withErrors(['order' => 'Hasil ukur ulang tidak dapat diubah pada status pesanan saat ini.']);
        }

        $validated = $request->validate([
            'actual_weight_kg' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'actual_carpet_length_cm' => ['nullable', 'numeric', 'min:0', 'max:5000'],
            'actual_carpet_width_cm' => ['nullable', 'numeric', 'min:0', 'max:5000'],
            'measurement_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $weightKg = (float) ($validated['actual_weight_kg'] ?? 0);
        $lengthCm = (float) ($validated['actual_carpet_length_cm'] ?? 0);
        $widthCm = (float) ($validated['actual_carpet_width_cm'] ?? 0);
        $areaCm2 = $lengthCm * $widthCm;

        if ($weightKg <= 0 && $areaCm2 <= 0) {
            return back()->withInput()->withErrors([
                'actual_weight_kg' => 'Masukkan hasil ukur berat baju (kg) atau ukuran karpet (panjang x lebar cm).',
            ]);
        }

        $subtotal = ($weightKg * $order->price_per_kg) + ($areaCm2 * $order->price_per_cm2);
        $total = max(0, $subtotal + $order->delivery_fee - $order->discount_amount);

        $order->update([
            'actual_weight_kg' => $weightKg,
            'actual_carpet_length_cm' => $lengthCm,
            'actual_carpet_width_cm' => $widthCm,
            'actual_area_cm2' => $areaCm2,
            'actual_subtotal' => round($subtotal),
            'actual_total' => round($total),
            'measurement_notes' => $validated['measurement_notes'] ?? null,
            'measured_at' => now(),
            'status' => Order::STATUS_PROCESSING,
        ]);

        return redirect()
            ->route('courier.orders.show', $order)
            ->with('success', 'Hasil ukur ulang disimpan. Nota siap dicetak ke printer thermal atau dikirim via WhatsApp.');
    }

    public function complete(Request $request, Order $order): RedirectResponse
    {
        $courier = $request->user();
        $this->authorizeCourierAccess($courier, $order);

        if ($order->status !== Order::STATUS_DELIVERING) {
            return back()->withErrors(['order' => 'Pesanan hanya bisa diselesaikan setelah Admin Cabang mengubah status menjadi Diantar Kurir.']);
        }

        $validated = $request->validate([
            'received_by_name' => ['required', 'string', 'max:120'],
            'delivery_note' => ['nullable', 'string', 'max:500'],
        ]);

        $order->update([
            'assigned_courier_id' => $order->assigned_courier_id ?? $courier->id,
            'received_by_name' => $validated['received_by_name'],
            'delivery_note' => $validated['delivery_note'] ?? null,
            'delivered_at' => now(),
            'status' => Order::STATUS_COMPLETED,
        ]);

        $this->notifications->markOrderNotificationsRead($order, $courier->id);

        return redirect()
            ->route('courier.orders.show', $order)
            ->with('success', 'Pesanan berhasil diselesaikan dan masuk ke rekap perolehan cabang.');
    }

    public function markNotificationRead(Request $request, OrderNotification $notification): RedirectResponse
    {
        if ($notification->user_id !== $request->user()->id) {
            abort(403);
        }

        $notification->update(['read_at' => now()]);

        return redirect()->route('courier.orders.show', $notification->order_id);
    }

    public function markAllNotificationsRead(Request $request): RedirectResponse
    {
        OrderNotification::query()
            ->where('user_id', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    private function authorizeCourierAccess(User $courier, Order $order): void
    {
        $branchIds = $courier->branchIdsForRole('kurir');

        if (! in_array($order->branch_id, $branchIds, true)) {
            abort(403, 'Anda tidak berwenang mengakses pesanan cabang lain.');
        }

        if ($order->assigned_courier_id !== null
            && $order->assigned_courier_id !== $courier->id
            && ! in_array($order->status, [Order::STATUS_DELIVERING], true)) {
            abort(403, 'Pesanan ini sedang ditangani kurir lain.');
        }
    }
}
