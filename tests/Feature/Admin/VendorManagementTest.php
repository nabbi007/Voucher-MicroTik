<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_create_vendor(): void
    {
        $admin = User::factory()->superAdmin()->create();

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/admin/vendors', [
                'name' => 'Vendor One',
                'email' => 'vendor1@example.com',
                'phone' => '233500001111',
                'temporary_password' => 'Password123!',
            ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.email', 'vendor1@example.com')
            ->assertJsonPath('data.status', 'ACTIVE');

        $this->assertDatabaseHas('users', [
            'email' => 'vendor1@example.com',
            'role' => User::ROLE_VENDOR,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    public function test_super_admin_can_suspend_vendor(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $vendor = User::factory()->create([
            'role' => User::ROLE_VENDOR,
            'status' => User::STATUS_ACTIVE,
        ]);

        $response = $this->actingAs($admin, 'sanctum')
            ->patchJson("/api/admin/vendors/{$vendor->id}/status", [
                'status' => User::STATUS_SUSPENDED,
            ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', User::STATUS_SUSPENDED);

        $this->assertDatabaseHas('users', [
            'id' => $vendor->id,
            'status' => User::STATUS_SUSPENDED,
        ]);
    }
}

