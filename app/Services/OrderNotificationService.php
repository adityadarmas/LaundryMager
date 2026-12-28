<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderNotification;
use App\Models\User;

class OrderNotificationService
{
    public function notifyBranchCouriers(Order $order, string $type, string $title, string $message): int
    {
        $targets = collect();

        if ($order->assigned_courier_id) {
            $courier = User::query()->where('is_active', true)->find($order->assigned_courier_id);
            if ($courier) {
                $targets->push($courier);
            }
        } else {
            $targets = $order->branch?->activeCouriers() ?? collect();
        }

        $count = 0;

        foreach ($targets as $courier) {
            OrderNotification::create([
                'order_id' => $order->id,
                'branch_id' => $order->branch_id,
                'user_id' => $courier->id,
                'type' => $type,
                'title' => $title,
                'message' => $message,
            ]);
            $count++;
        }

        return $count;
    }

    public function markOrderNotificationsRead(Order $order, ?int $userId = null): void
    {
        $query = OrderNotification::query()
            ->where('order_id', $order->id)
            ->whereNull('read_at');

        if ($userId !== null) {
            $query->where('user_id', $userId);
        }

        $query->update(['read_at' => now()]);
    }
}
