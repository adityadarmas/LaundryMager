<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\ContactMessage;
use App\Models\LaundrySetting;
use App\Models\Order;
use App\Models\OrderNotification;
use App\Models\Promotion;
use App\Services\RevenueChartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly RevenueChartService $revenueCharts,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->hasGlobalRole('owner')) {
            $role = 'owner';
            $roleLabel = 'Owner';
        } elseif ($user->hasAnyRole('admin_cabang')) {
            $role = 'admin_cabang';
            $roleLabel = 'Admin Cabang';
        } elseif ($user->hasAnyRole('kurir')) {
            $role = 'kurir';
            $roleLabel = 'Kurir';
        } else {
            $role = 'karyawan';
            $roleLabel = 'Kasir / Staf';
        }

        $isManager = in_array($role, ['owner', 'admin_cabang'], true);
        $branchIds = $role === 'admin_cabang' ? $user->branchIdsForRole('admin_cabang') : null;

        $setting = Schema::hasTable('laundry_settings')
            ? LaundrySetting::current()
            : null;

        $stats = [
            'active_promotions' => Schema::hasTable('promotions') ? Promotion::active()->count() : 0,
            'total_promotions' => Schema::hasTable('promotions') ? Promotion::count() : 0,
            'unread_messages' => Schema::hasTable('contact_messages') ? ContactMessage::where('is_read', false)->count() : 0,
            'total_messages' => Schema::hasTable('contact_messages') ? ContactMessage::count() : 0,
            'active_branches' => Schema::hasTable('branches') ? Branch::where('is_active', true)->count() : 0,
            'total_branches' => Schema::hasTable('branches') ? Branch::count() : 0,
            'active_orders' => Schema::hasTable('orders')
                ? Order::query()
                    ->when($branchIds !== null, fn ($q) => $q->whereIn('branch_id', $branchIds ?: [0]))
                    ->whereNotIn('status', [Order::STATUS_COMPLETED, Order::STATUS_CANCELLED])
                    ->count()
                : 0,
            'courier_unread' => ($role === 'kurir' && Schema::hasTable('order_notifications'))
                ? OrderNotification::query()->where('user_id', $user->id)->whereNull('read_at')->count()
                : 0,
            'courier_active' => ($role === 'kurir' && Schema::hasTable('orders'))
                ? Order::query()
                    ->where('assigned_courier_id', $user->id)
                    ->whereIn('status', [Order::STATUS_PICKING_UP, Order::STATUS_PROCESSING, Order::STATUS_READY, Order::STATUS_DELIVERING])
                    ->count()
                : 0,
        ];

        $revenueChart = $isManager
            ? $this->revenueCharts->build($branchIds, 7)
            : null;

        $recentMessages = ($isManager && Schema::hasTable('contact_messages'))
            ? ContactMessage::query()->latest()->limit(5)->get()
            : collect();

        $activePromotions = ($isManager && Schema::hasTable('promotions'))
            ? Promotion::active()->limit(5)->get()
            : collect();

        $recentOrders = ($isManager && Schema::hasTable('orders'))
            ? Order::query()
                ->with(['branch', 'courier'])
                ->when($branchIds !== null, fn ($q) => $q->whereIn('branch_id', $branchIds ?: [0]))
                ->latest()
                ->limit(5)
                ->get()
            : collect();

        return view('dashboard', [
            'user' => $user,
            'role' => $role,
            'roleLabel' => $roleLabel,
            'isManager' => $isManager,
            'setting' => $setting,
            'stats' => $stats,
            'revenueChart' => $revenueChart,
            'recentMessages' => $recentMessages,
            'activePromotions' => $activePromotions,
            'recentOrders' => $recentOrders,
        ]);
    }
}
