<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['message' => 'Admin products list']);
    }

    public function store(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Create product', 'payload' => $request->all()]);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(['message' => 'Show product', 'id' => $id]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        return response()->json(['message' => 'Update product', 'id' => $id, 'payload' => $request->all()]);
    }

    public function destroy(int $id): JsonResponse
    {
        return response()->json(['message' => 'Delete product', 'id' => $id]);
    }
}
