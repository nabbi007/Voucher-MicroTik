<?php

namespace App\Http\Controllers\Api\Webhooks;

use App\Http\Controllers\Controller;
use App\Services\Payments\PaystackService;
use App\Services\Wallet\WalletService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

class PaystackWebhookController extends Controller
{
    public function __construct(
        private PaystackService $paystackService,
        private WalletService $walletService
    ) {
    }

    /**
     * Receive and process Paystack webhook.
     */
    public function handle(Request $request): JsonResponse
    {
        $rawPayload = $request->getContent();
        $signature = $request->header('x-paystack-signature');

        if (! $this->paystackService->verifyWebhookSignature($rawPayload, $signature)) {
            throw new HttpException(401, 'Invalid webhook signature.');
        }

        /** @var array<string, mixed> $payload */
        $payload = (array) $request->json()->all();
        $this->walletService->processPaystackWebhook($payload);

        return response()->json([
            'success' => true,
            'data' => null,
            'message' => 'Webhook processed.',
        ], 200);
    }
}

