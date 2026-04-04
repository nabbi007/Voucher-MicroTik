<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ManualWalletAdjustmentRequest;
use App\Models\User;
use App\Services\Wallet\WalletService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpKernel\Exception\HttpException;

class WalletAdjustmentController extends Controller
{
    public function __construct(private WalletService $walletService)
    {
    }

    /**
     * Manual wallet credit/debit by admin.
     */
    public function store(ManualWalletAdjustmentRequest $request, User $vendor): JsonResponse
    {
        if ($vendor->role !== User::ROLE_VENDOR) {
            throw new HttpException(422, 'Target user is not a vendor.');
        }

        $payload = $request->validated();
        $ledger = $this->walletService->manualAdjust(
            $request->user(),
            $vendor,
            (float) $payload['amount'],
            $payload['reason']
        );

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $ledger->id,
                'type' => $ledger->type,
                'amount' => $ledger->amount,
                'balance_after' => $ledger->balance_after,
                'reference' => $ledger->reference,
            ],
            'message' => 'Wallet adjustment applied.',
        ], 201);
    }
}

