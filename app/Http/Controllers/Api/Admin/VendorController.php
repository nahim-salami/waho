<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['message' => 'Admin vendors list']);
    }

    public function store(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Create vendor', 'payload' => $request->all()]);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(['message' => 'Show vendor', 'id' => $id]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        return response()->json(['message' => 'Update vendor', 'id' => $id, 'payload' => $request->all()]);
    }

    public function destroy(int $id): JsonResponse
    {
        return response()->json(['message' => 'Delete vendor', 'id' => $id]);
    }
}
