<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function show(): JsonResponse
    {
        return response()->json(['message' => 'Cart content placeholder']);
    }

    public function addItem(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Add item to cart', 'payload' => $request->all()]);
    }

    public function updateItem(int $id, Request $request): JsonResponse
    {
        return response()->json(['message' => 'Update cart item', 'id' => $id, 'payload' => $request->all()]);
    }

    public function removeItem(int $id): JsonResponse
    {
        return response()->json(['message' => 'Remove cart item', 'id' => $id]);
    }
}
