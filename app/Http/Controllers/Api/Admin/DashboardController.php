<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function summary(): JsonResponse
    {
        return response()->json([
            'message' => 'Admin dashboard summary',
            'data' => [
                'revenue' => 0,
                'orders' => 0,
                'customers' => 0,
            ],
        ]);
    }
}
