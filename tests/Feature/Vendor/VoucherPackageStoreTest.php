<?php

namespace Tests\Feature\Vendor;

use App\Models\User;
use App\Models\VoucherPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VoucherPackageStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_vendor_store_lists_only_active_packages(): void
    {
        $vendor = User::factory()->create([
            'role' => User::ROLE_VENDOR,
            'status' => User::STATUS_ACTIVE,
            'pin' => bcrypt('1234'),
        ]);

        $active = VoucherPackage::factory()->create(['status' => VoucherPackage::STATUS_ACTIVE]);
        VoucherPackage::factory()->create(['status' => VoucherPackage::STATUS_INACTIVE]);

        $response = $this->actingAs($vendor, 'sanctum')
            ->getJson('/api/vendor/packages');

        $response->assertOk()
            ->assertJsonPath('success', true);

        $items = $response->json('data');
        $this->assertCount(1, $items);
        $this->assertSame($active->id, $items[0]['id']);
    }
}

