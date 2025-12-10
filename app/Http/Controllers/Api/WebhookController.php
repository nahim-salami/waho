<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function fedaPay(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Webhook received', 'payload' => $request->all()]);
    }
}
