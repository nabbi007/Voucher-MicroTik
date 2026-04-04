<?php

namespace App\Services\Payments;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpException;

class PaystackService
{
    /**
     * Initialize a Mobile Money charge via Paystack.
     *
     * @return array{reference:string, gateway_response:array<string,mixed>}
     */
    public function initializeTopUp(
        string $email,
        float $amount,
        string $phone,
        string $network
    ): array {
        $reference = 'CW_TOPUP_'.Str::upper(Str::random(16));

        $response = Http::withToken((string) config('services.paystack.secret_key'))
            ->acceptJson()
            ->post((string) config('services.paystack.base_url').'/transaction/initialize', [
                'email' => $email,
                'amount' => (int) round($amount * 100),
                'reference' => $reference,
                'channels' => ['mobile_money'],
                'metadata' => [
                    'phone' => $phone,
                    'network' => $network,
                ],
            ]);

        if (! $response->successful() || ! (bool) data_get($response->json(), 'status')) {
            throw new HttpException(502, 'Failed to initialize Paystack top-up request.');
        }

        return [
            'reference' => $reference,
            'gateway_response' => (array) $response->json(),
        ];
    }

    /**
     * Validate Paystack webhook signature.
     */
    public function verifyWebhookSignature(string $rawPayload, ?string $signature): bool
    {
        if (empty($signature)) {
            return false;
        }

        $computed = hash_hmac('sha512', $rawPayload, (string) config('services.paystack.secret_key'));

        return hash_equals($computed, $signature);
    }
}

