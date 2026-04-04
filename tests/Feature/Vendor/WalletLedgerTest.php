<?php

namespace Tests\Feature\Vendor;

use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WalletLedgerTest extends TestCase
{
    use RefreshDatabase;

    public function test_vendor_can_view_wallet_transactions_with_filters(): void
    {
        $vendor = User::factory()->create([
            'role' => User::ROLE_VENDOR,
            'status' => User::STATUS_ACTIVE,
            'pin' => bcrypt('1234'),
        ]);

        WalletTransaction::factory()->create([
            'vendor_id' => $vendor->id,
            'type' => WalletTransaction::TYPE_TOP_UP,
            'created_at' => now()->subDays(1),
            'updated_at' => now()->subDays(1),
        ]);

        WalletTransaction::factory()->create([
            'vendor_id' => $vendor->id,
            'type' => WalletTransaction::TYPE_MANUAL_CREDIT,
            'created_at' => now()->subDays(10),
            'updated_at' => now()->subDays(10),
        ]);

        $response = $this->actingAs($vendor, 'sanctum')
            ->getJson('/api/vendor/wallet/transactions?type=TOP_UP&date_from='.now()->subDays(3)->toDateString().'&date_to='.now()->toDateString());

        $response->assertOk()
            ->assertJsonPath('success', true);

        $items = $response->json('data.data');
        $this->assertCount(1, $items);
        $this->assertSame(WalletTransaction::TYPE_TOP_UP, $items[0]['type']);
    }
}

