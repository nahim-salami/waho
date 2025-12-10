<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['message' => 'Wishlist placeholder']);
    }

    public function store(int $product): JsonResponse
    {
        return response()->json(['message' => 'Product added to wishlist', 'product_id' => $product]);
    }

    public function destroy(int $product): JsonResponse
    {
        return response()->json(['message' => 'Product removed from wishlist', 'product_id' => $product]);
    }
}
