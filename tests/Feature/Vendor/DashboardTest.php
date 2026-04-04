<?php

namespace Tests\Feature\Vendor;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_vendor_dashboard_returns_wallet_and_summary(): void
    {
        $vendor = User::factory()->create([
            'role' => User::ROLE_VENDOR,
            'status' => User::STATUS_ACTIVE,
            'wallet_balance' => 42.50,
            'pin' => bcrypt('1234'),
        ]);

        $response = $this->actingAs($vendor, 'sanctum')
            ->getJson('/api/vendor/dashboard');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.wallet_balance', '42.50')
            ->assertJsonPath('data.voucher_summary.unused', 0)
            ->assertJsonPath('data.voucher_summary.active', 0)
            ->assertJsonPath('data.voucher_summary.expired', 0);
    }

    public function test_super_admin_cannot_access_vendor_dashboard(): void
    {
        $admin = User::factory()->superAdmin()->create([
            'status' => User::STATUS_ACTIVE,
        ]);

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/vendor/dashboard');

        $response->assertForbidden()
            ->assertJsonPath('success', false);
    }

    public function test_vendor_without_pin_cannot_access_dashboard(): void
    {
        $vendor = User::factory()->create([
            'role' => User::ROLE_VENDOR,
            'status' => User::STATUS_ACTIVE,
            'pin' => null,
        ]);

        $response = $this->actingAs($vendor, 'sanctum')
            ->getJson('/api/vendor/dashboard');

        $response->assertForbidden()
            ->assertJsonPath('success', false);
    }
}
