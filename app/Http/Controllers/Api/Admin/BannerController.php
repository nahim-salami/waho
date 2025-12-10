<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['message' => 'Admin banners list']);
    }

    public function store(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Create banner', 'payload' => $request->all()]);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(['message' => 'Show banner', 'id' => $id]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        return response()->json(['message' => 'Update banner', 'id' => $id, 'payload' => $request->all()]);
    }

    public function destroy(int $id): JsonResponse
    {
        return response()->json(['message' => 'Delete banner', 'id' => $id]);
    }
}
