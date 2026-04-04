<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Voucher;
use App\Models\VoucherBatch;
use App\Models\VoucherPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VoucherPackageManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_package_with_required_and_optional_fields(): void
    {
        $admin = User::factory()->superAdmin()->create();

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/admin/packages', [
                'name' => '1 Hour Basic',
                'duration_minutes' => 60,
                'wholesale_price' => 2.50,
                'mikrotik_profile' => 'basic_60m',
                'data_cap_mb' => 1024,
                'download_mbps' => 5,
                'upload_mbps' => 2,
            ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', VoucherPackage::STATUS_ACTIVE);

        $this->assertDatabaseHas('voucher_packages', [
            'name' => '1 Hour Basic',
            'status' => VoucherPackage::STATUS_ACTIVE,
            'mikrotik_profile' => 'basic_60m',
        ]);
    }

    public function test_duplicate_package_name_is_rejected(): void
    {
        $admin = User::factory()->superAdmin()->create();
        VoucherPackage::factory()->create(['name' => 'Daily Plus']);

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/admin/packages', [
                'name' => 'Daily Plus',
                'duration_minutes' => 1440,
                'wholesale_price' => 8.00,
                'mikrotik_profile' => 'daily_plus',
            ]);

        $response->assertStatus(422)
            ->assertJsonPath('success', false);
    }

    public function test_admin_can_deactivate_package_and_get_warning_if_unused_or_active_vouchers_exist(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $vendor = User::factory()->create(['role' => User::ROLE_VENDOR]);
        $package = VoucherPackage::factory()->create(['status' => VoucherPackage::STATUS_ACTIVE]);
        $batch = VoucherBatch::factory()->create([
            'vendor_id' => $vendor->id,
            'package_id' => $package->id,
        ]);

        Voucher::factory()->count(2)->create([
            'batch_id' => $batch->id,
            'status' => Voucher::STATUS_UNUSED,
        ]);

        Voucher::factory()->create([
            'batch_id' => $batch->id,
            'status' => Voucher::STATUS_ACTIVE,
        ]);

        $response = $this->actingAs($admin, 'sanctum')
            ->patchJson("/api/admin/packages/{$package->id}", [
                'status' => VoucherPackage::STATUS_INACTIVE,
            ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.package.status', VoucherPackage::STATUS_INACTIVE);

        $this->assertStringContainsString('UNUSED/ACTIVE vouchers', (string) $response->json('data.warning'));
    }

    public function test_package_analytics_can_filter_by_status_and_date_range(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $vendor = User::factory()->create(['role' => User::ROLE_VENDOR]);

        $activePackage = VoucherPackage::factory()->create(['status' => VoucherPackage::STATUS_ACTIVE]);
        $inactivePackage = VoucherPackage::factory()->create(['status' => VoucherPackage::STATUS_INACTIVE]);

        VoucherBatch::factory()->create([
            'vendor_id' => $vendor->id,
            'package_id' => $activePackage->id,
            'total_cost' => 30.00,
            'created_at' => now()->subDays(2),
            'updated_at' => now()->subDays(2),
        ]);

        VoucherBatch::factory()->create([
            'vendor_id' => $vendor->id,
            'package_id' => $inactivePackage->id,
            'total_cost' => 40.00,
            'created_at' => now()->subDays(10),
            'updated_at' => now()->subDays(10),
        ]);

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/admin/packages?status=ACTIVE&date_from='.now()->subDays(3)->toDateString().'&date_to='.now()->toDateString());

        $response->assertOk()
            ->assertJsonPath('success', true);

        $items = $response->json('data.data');
        $this->assertCount(1, $items);
        $this->assertSame($activePackage->id, $items[0]['id']);
        $this->assertSame(1, $items[0]['total_sold']);
        $this->assertSame('30.00', $items[0]['total_revenue']);
    }
}

