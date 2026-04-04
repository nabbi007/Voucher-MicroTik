<?php

namespace Tests\Feature\Vendor;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PinManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_vendor_can_set_pin_once(): void
    {
        $vendor = User::factory()->create([
            'role' => User::ROLE_VENDOR,
            'pin' => null,
        ]);

        $response = $this->actingAs($vendor, 'sanctum')
            ->postJson('/api/vendor/pin/setup', [
                'pin' => '1234',
            ]);

        $response->assertOk()
            ->assertJsonPath('success', true);

        $vendor->refresh();
        $this->assertNotNull($vendor->pin);
        $this->assertNotSame('1234', $vendor->pin);
    }

    public function test_vendor_can_update_pin_with_current_pin(): void
    {
        $vendor = User::factory()->create([
            'role' => User::ROLE_VENDOR,
            'pin' => bcrypt('1234'),
        ]);

        $response = $this->actingAs($vendor, 'sanctum')
            ->postJson('/api/vendor/pin/update', [
                'current_pin' => '1234',
                'new_pin' => '4321',
            ]);

        $response->assertOk()
            ->assertJsonPath('success', true);
    }

    public function test_pin_verification_locks_after_three_wrong_attempts(): void
    {
        $vendor = User::factory()->create([
            'role' => User::ROLE_VENDOR,
            'pin' => bcrypt('1234'),
            'pin_failed_attempts' => 0,
            'pin_locked_until' => null,
        ]);

        for ($i = 0; $i < 3; $i++) {
            $this->actingAs($vendor, 'sanctum')
                ->postJson('/api/vendor/pin/verify', [
                    'pin' => '9999',
                ])
                ->assertStatus(422);

            $vendor->refresh();
        }

        $this->assertNotNull($vendor->pin_locked_until);

        $lockedResponse = $this->actingAs($vendor, 'sanctum')
            ->postJson('/api/vendor/pin/verify', [
                'pin' => '1234',
            ]);

        $lockedResponse->assertStatus(423)
            ->assertJsonPath('success', false);
    }
}

