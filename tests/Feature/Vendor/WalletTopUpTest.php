<?php

namespace Tests\Feature\Vendor;

use App\Jobs\InitiatePaystackTopUpJob;
use App\Models\MobileMoneyTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class WalletTopUpTest extends TestCase
{
    use RefreshDatabase;

    public function test_vendor_can_initiate_wallet_topup_request(): void
    {
        Queue::fake();

        $vendor = User::factory()->create([
            'role' => User::ROLE_VENDOR,
            'status' => User::STATUS_ACTIVE,
            'pin' => bcrypt('1234'),
        ]);

        $response = $this->actingAs($vendor, 'sanctum')
            ->postJson('/api/vendor/wallet/topups', [
                'amount' => 10,
                'network' => 'MTN',
                'phone' => '233500000001',
            ]);

        $response->assertStatus(202)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', MobileMoneyTransaction::STATUS_PENDING);

        $this->assertDatabaseCount('mobile_money_transactions', 1);
        Queue::assertPushed(InitiatePaystackTopUpJob::class);
    }

    public function test_topup_validation_enforces_minimum_amount_and_network(): void
    {
        $vendor = User::factory()->create([
            'role' => User::ROLE_VENDOR,
            'status' => User::STATUS_ACTIVE,
            'pin' => bcrypt('1234'),
        ]);

        $response = $this->actingAs($vendor, 'sanctum')
            ->postJson('/api/vendor/wallet/topups', [
                'amount' => 1,
                'network' => 'BADNET',
                'phone' => '233500000001',
            ]);

        $response->assertStatus(422)
            ->assertJsonPath('success', false);
    }
}

