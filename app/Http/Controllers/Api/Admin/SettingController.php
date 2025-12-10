<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['message' => 'Settings list']);
    }

    public function store(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Create setting', 'payload' => $request->all()]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        return response()->json(['message' => 'Update setting', 'id' => $id, 'payload' => $request->all()]);
    }
}
