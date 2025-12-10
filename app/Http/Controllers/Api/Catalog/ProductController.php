<?php

namespace App\Http\Controllers\Api\Catalog;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $products = Product::with(['vendor', 'category', 'images'])->paginate($request->get('per_page', 15));

        return response()->json([
            'message' => 'Products listing',
            'data' => $products,
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $product = Product::with(['variants.attributeValues', 'images', 'vendor', 'category', 'reviews'])->where('slug', $slug)->firstOrFail();

        return response()->json([
            'message' => 'Product detail',
            'data' => $product,
        ]);
    }

    public function recommendations(Product $product): JsonResponse
    {
        return response()->json([
            'message' => 'Recommendations placeholder',
            'product_id' => $product->id,
        ]);
    }
}
