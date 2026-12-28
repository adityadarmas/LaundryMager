<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderReceiptController extends Controller
{
    public function __invoke(Request $request, Order $order): View
    {
        $user = $request->user();
        $isOwner = $user->hasGlobalRole('owner');
        $isBranchAdmin = in_array($order->branch_id, $user->branchIdsForRole('admin_cabang'), true);
        $isCourier = in_array($order->branch_id, $user->branchIdsForRole('kurir'), true)
            && ($order->assigned_courier_id === $user->id || $order->assigned_courier_id === null);

        if (! $isOwner && ! $isBranchAdmin && ! $isCourier) {
            abort(403, 'Anda tidak berwenang melihat nota pesanan ini.');
        }

        $order->load(['branch', 'courier']);

        return view('orders.receipt', [
            'order' => $order,
            'whatsappText' => $order->receiptMessageText(),
        ]);
    }
}
