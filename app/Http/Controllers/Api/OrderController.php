<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $orders = Order::with(['items', 'shippingAddress'])->paginate($request->get('per_page', 15));

        return response()->json([
            'message' => 'Orders listing',
            'data' => $orders,
        ]);
    }

    public function show(Order $order): JsonResponse
    {
        return response()->json([
            'message' => 'Order detail',
            'data' => $order->load(['items', 'statuses', 'shippingAddress']),
        ]);
    }
}
