<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;

class RevenueChartService
{
    /**
     * Bangun seri grafik pendapatan harian 7 hari terakhir (dan ringkasan per cabang opsional).
     *
     * @param  array<int, int>|null  $branchIds
     * @return array{
     *     total_revenue: float,
     *     completed_orders: int,
     *     max_bar: float,
     *     daily: array<int, array{label: string, date: string, amount: float, orders: int, height_pct: int}>,
     *     branches: array<int, array{name: string, amount: float, orders: int, width_pct: int}>
     * }
     */
    public function build(?array $branchIds = null, int $days = 7): array
    {
        if (! Schema::hasTable('orders')) {
            return [
                'total_revenue' => 0.0,
                'completed_orders' => 0,
                'max_bar' => 0.0,
                'daily' => [],
                'branches' => [],
            ];
        }

        $baseQuery = Order::query()->where('status', Order::STATUS_COMPLETED);

        if ($branchIds !== null) {
            $baseQuery->whereIn('branch_id', $branchIds ?: [0]);
        }

        $allCompleted = $baseQuery->get(['branch_id', 'actual_total', 'estimated_total', 'delivered_at', 'updated_at']);

        $totalRevenue = 0.0;
        $byDate = [];
        $byBranch = [];

        foreach ($allCompleted as $order) {
            $amount = $order->actual_total > 0 ? (float) $order->actual_total : (float) $order->estimated_total;
            $totalRevenue += $amount;

            $dateKey = ($order->delivered_at ?? $order->updated_at ?? now())->toDateString();
            $byDate[$dateKey]['amount'] = ($byDate[$dateKey]['amount'] ?? 0.0) + $amount;
            $byDate[$dateKey]['orders'] = ($byDate[$dateKey]['orders'] ?? 0) + 1;

            $byBranch[$order->branch_id]['amount'] = ($byBranch[$order->branch_id]['amount'] ?? 0.0) + $amount;
            $byBranch[$order->branch_id]['orders'] = ($byBranch[$order->branch_id]['orders'] ?? 0) + 1;
        }

        $daily = [];
        $maxBar = 0.0;
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $key = $date->toDateString();
            $amount = (float) ($byDate[$key]['amount'] ?? 0.0);
            $orders = (int) ($byDate[$key]['orders'] ?? 0);
            $maxBar = max($maxBar, $amount);

            $daily[] = [
                'label' => $date->translatedFormat('d M'),
                'date' => $key,
                'amount' => $amount,
                'orders' => $orders,
                'height_pct' => 0,
            ];
        }

        foreach ($daily as &$row) {
            $row['height_pct'] = $maxBar > 0 ? max($row['amount'] > 0 ? 8 : 0, (int) round(($row['amount'] / $maxBar) * 100)) : 0;
        }
        unset($row);

        $branchNames = Branch::query()->pluck('name', 'id');
        $branches = [];
        $maxBranch = 0.0;

        foreach ($branchNames as $id => $name) {
            if ($branchIds !== null && ! in_array((int) $id, array_map('intval', $branchIds), true)) {
                continue;
            }
            $amount = (float) ($byBranch[$id]['amount'] ?? 0.0);
            $orders = (int) ($byBranch[$id]['orders'] ?? 0);
            $maxBranch = max($maxBranch, $amount);

            $branches[] = [
                'name' => $name,
                'amount' => $amount,
                'orders' => $orders,
                'width_pct' => 0,
            ];
        }

        usort($branches, fn ($a, $b) => $b['amount'] <=> $a['amount']);

        foreach ($branches as &$branchRow) {
            $branchRow['width_pct'] = $maxBranch > 0 ? max($branchRow['amount'] > 0 ? 8 : 0, (int) round(($branchRow['amount'] / $maxBranch) * 100)) : 0;
        }
        unset($branchRow);

        return [
            'total_revenue' => $totalRevenue,
            'completed_orders' => $allCompleted->count(),
            'max_bar' => $maxBar,
            'daily' => $daily,
            'branches' => $branches,
        ];
    }
}
