<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WalletAdjustmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_apply_manual_credit_and_debit(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $vendor = User::factory()->create([
            'role' => User::ROLE_VENDOR,
            'wallet_balance' => 20,
        ]);

        $creditResponse = $this->actingAs($admin, 'sanctum')
            ->postJson("/api/admin/vendors/{$vendor->id}/wallet-adjustments", [
                'amount' => 15,
                'reason' => 'Compensation',
            ]);

        $creditResponse->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.type', WalletTransaction::TYPE_MANUAL_CREDIT);

        $debitResponse = $this->actingAs($admin, 'sanctum')
            ->postJson("/api/admin/vendors/{$vendor->id}/wallet-adjustments", [
                'amount' => -5,
                'reason' => 'Correction',
            ]);

        $debitResponse->assertCreated()
            ->assertJsonPath('data.type', WalletTransaction::TYPE_MANUAL_DEBIT);

        $vendor->refresh();
        $this->assertSame('30.00', $vendor->wallet_balance);
        $this->assertDatabaseCount('wallet_transactions', 2);
    }

    public function test_manual_adjustment_requires_reason(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $vendor = User::factory()->create(['role' => User::ROLE_VENDOR]);

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson("/api/admin/vendors/{$vendor->id}/wallet-adjustments", [
                'amount' => 5,
            ]);

        $response->assertStatus(422);
    }
}

