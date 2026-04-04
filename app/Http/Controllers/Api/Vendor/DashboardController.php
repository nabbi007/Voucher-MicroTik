<?php

namespace App\Http\Controllers\Api\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Return a lightweight vendor dashboard summary.
     */
    public function index(Request $request): JsonResponse
    {
        $vendor = $request->user();

        return response()->json([
            'success' => true,
            'data' => [
                'wallet_balance' => $vendor->wallet_balance,
                'voucher_summary' => [
                    'unused' => 0,
                    'active' => 0,
                    'expired' => 0,
                ],
            ],
            'message' => 'Vendor dashboard summary loaded.',
        ], 200);
    }
}

