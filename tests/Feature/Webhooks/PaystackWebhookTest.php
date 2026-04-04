<?php

namespace Tests\Feature\Webhooks;

use App\Models\MobileMoneyTransaction;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaystackWebhookTest extends TestCase
{
    use RefreshDatabase;

    public function test_webhook_with_valid_signature_credits_wallet_once(): void
    {
        config()->set('services.paystack.secret_key', 'test_secret');

        $vendor = User::factory()->create([
            'role' => User::ROLE_VENDOR,
            'wallet_balance' => 0,
        ]);

        $momoTx = MobileMoneyTransaction::factory()->create([
            'vendor_id' => $vendor->id,
            'reference' => 'CW_TOPUP_REF_1',
            'status' => MobileMoneyTransaction::STATUS_PENDING,
            'amount' => 12.50,
        ]);

        $payload = [
            'event' => 'charge.success',
            'data' => [
                'reference' => $momoTx->reference,
            ],
        ];

        $raw = json_encode($payload, JSON_THROW_ON_ERROR);
        $sig = hash_hmac('sha512', $raw, 'test_secret');

        $response = $this->withHeader('x-paystack-signature', $sig)
            ->postJson('/api/webhooks/paystack', $payload);

        $response->assertOk()
            ->assertJsonPath('success', true);

        $vendor->refresh();
        $this->assertSame('12.50', $vendor->wallet_balance);
        $this->assertDatabaseHas('wallet_transactions', [
            'vendor_id' => $vendor->id,
            'reference' => $momoTx->reference,
            'type' => WalletTransaction::TYPE_TOP_UP,
        ]);

        $this->withHeader('x-paystack-signature', $sig)
            ->postJson('/api/webhooks/paystack', $payload)
            ->assertOk();

        $this->assertDatabaseCount('wallet_transactions', 1);
    }

    public function test_webhook_with_invalid_signature_is_rejected(): void
    {
        config()->set('services.paystack.secret_key', 'test_secret');

        $payload = [
            'event' => 'charge.success',
            'data' => [
                'reference' => 'any-ref',
            ],
        ];

        $response = $this->withHeader('x-paystack-signature', 'bad')
            ->postJson('/api/webhooks/paystack', $payload);

        $response->assertStatus(401)
            ->assertJsonPath('success', false);
    }
}

