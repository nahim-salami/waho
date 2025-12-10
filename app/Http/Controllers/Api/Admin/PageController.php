<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['message' => 'Admin pages list']);
    }

    public function store(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Create page', 'payload' => $request->all()]);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(['message' => 'Show page', 'id' => $id]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        return response()->json(['message' => 'Update page', 'id' => $id, 'payload' => $request->all()]);
    }

    public function destroy(int $id): JsonResponse
    {
        return response()->json(['message' => 'Delete page', 'id' => $id]);
    }
}
