<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderTrackingController extends Controller
{
    public function __invoke(Request $request): View
    {
        $orderCode = strtoupper(trim((string) $request->query('order_code', '')));
        $phone = preg_replace('/\D+/', '', (string) $request->query('phone', ''));
        $order = null;
        $notFound = false;

        if ($orderCode !== '' && $phone !== '') {
            $candidate = Order::query()
                ->with(['branch', 'courier'])
                ->where('order_code', $orderCode)
                ->first();

            if ($candidate) {
                $candidateDigits = preg_replace('/\D+/', '', (string) $candidate->customer_phone);
                $matchesPhone = $candidateDigits !== '' && (
                    $candidateDigits === $phone
                    || str_ends_with($candidateDigits, $phone)
                    || str_ends_with($phone, $candidateDigits)
                );

                if ($matchesPhone) {
                    $order = $candidate;
                }
            }

            if (! $order) {
                $notFound = true;
            }
        }

        return view('orders.track', [
            'orderCode' => $orderCode,
            'phoneInput' => (string) $request->query('phone', ''),
            'order' => $order,
            'notFound' => $notFound,
        ]);
    }
}
