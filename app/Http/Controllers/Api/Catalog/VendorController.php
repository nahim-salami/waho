<?php

namespace App\Http\Controllers\Api\Catalog;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\JsonResponse;

class VendorController extends Controller
{
    public function show(string $slug): JsonResponse
    {
        $vendor = Vendor::with('products')->where('slug', $slug)->firstOrFail();

        return response()->json([
            'message' => 'Vendor detail',
            'data' => $vendor,
        ]);
    }
}
