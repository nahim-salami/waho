<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Product $product): JsonResponse
    {
        return response()->json([
            'message' => 'Product reviews',
            'data' => $product->reviews()->latest()->get(),
        ]);
    }

    public function store(Product $product, Request $request): JsonResponse
    {
        return response()->json([
            'message' => 'Review creation placeholder',
            'product_id' => $product->id,
            'payload' => $request->all(),
        ]);
    }

    public function destroy(Review $review): JsonResponse
    {
        return response()->json([
            'message' => 'Review deletion placeholder',
            'review_id' => $review->id,
        ]);
    }
}
