<?php

namespace App\Http\Controllers\Api\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Vendor\InitiateWalletTopUpRequest;
use App\Http\Requests\Vendor\ListWalletTransactionsRequest;
use App\Jobs\InitiatePaystackTopUpJob;
use App\Services\Wallet\WalletService;
use Illuminate\Http\JsonResponse;

class WalletController extends Controller
{
    public function __construct(private WalletService $walletService)
    {
    }

    /**
     * Initiate wallet top-up by Mobile Money.
     */
    public function initiateTopUp(InitiateWalletTopUpRequest $request): JsonResponse
    {
        $vendor = $request->user();
        $payload = $request->validated();

        $momoTx = $this->walletService->createPendingTopUp(
            $vendor,
            (float) $payload['amount'],
            $payload['network'],
            $payload['phone']
        );

        InitiatePaystackTopUpJob::dispatch($momoTx->id);

        return response()->json([
            'success' => true,
            'data' => [
                'reference' => $momoTx->reference,
                'status' => $momoTx->status,
            ],
            'message' => 'Top-up request submitted. Approve payment prompt on your phone.',
        ], 202);
    }

    /**
     * Vendor wallet ledger.
     */
    public function transactions(ListWalletTransactionsRequest $request): JsonResponse
    {
        $vendor = $request->user();
        $ledger = $this->walletService->vendorLedger($vendor, $request->validated());

        return response()->json([
            'success' => true,
            'data' => $ledger->through(function ($tx) {
                return [
                    'id' => $tx->id,
                    'type' => $tx->type,
                    'amount' => $tx->amount,
                    'balance_before' => $tx->balance_before,
                    'balance_after' => $tx->balance_after,
                    'reference' => $tx->reference,
                    'note' => $tx->note,
                    'created_at' => $tx->created_at?->toISOString(),
                ];
            }),
            'message' => 'Wallet transactions retrieved.',
        ], 200);
    }
}

