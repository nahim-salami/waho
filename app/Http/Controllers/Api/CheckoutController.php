<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function createOrder(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Order creation placeholder', 'payload' => $request->all()]);
    }

    public function initFedaPay(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Init FedaPay placeholder', 'payload' => $request->all()]);
    }
}
