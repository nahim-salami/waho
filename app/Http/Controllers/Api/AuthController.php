<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Registration endpoint stub', 'payload' => $request->only(['email', 'password'])]);
    }

    public function login(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Login endpoint stub', 'payload' => $request->only(['email'])]);
    }

    public function logout(): JsonResponse
    {
        return response()->json(['message' => 'Logout endpoint stub']);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Authenticated user', 'user' => $request->user()]);
    }
}
