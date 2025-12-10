<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['message' => 'Admin categories list']);
    }

    public function store(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Create category', 'payload' => $request->all()]);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(['message' => 'Show category', 'id' => $id]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        return response()->json(['message' => 'Update category', 'id' => $id, 'payload' => $request->all()]);
    }

    public function destroy(int $id): JsonResponse
    {
        return response()->json(['message' => 'Delete category', 'id' => $id]);
    }
}
