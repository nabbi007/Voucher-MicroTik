<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_vendor_can_login_and_receive_token(): void
    {
        $vendor = User::factory()->create([
            'password' => bcrypt('Password123!'),
            'role' => User::ROLE_VENDOR,
            'status' => User::STATUS_ACTIVE,
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => $vendor->email,
            'password' => 'Password123!',
            'device_name' => 'test-device',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.id', $vendor->id)
            ->assertJsonPath('data.redirect_to', '/vendor/dashboard')
            ->assertCookie('access_token')
            ->assertJsonStructure([
                'success',
                'data' => [
                    'user' => ['id', 'name', 'email', 'role', 'status'],
                    'redirect_to',
                ],
                'message',
            ]);
    }

    public function test_admin_login_returns_admin_dashboard_redirect(): void
    {
        $admin = User::factory()->superAdmin()->create([
            'password' => bcrypt('Password123!'),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => $admin->email,
            'password' => 'Password123!',
            'device_name' => 'admin-device',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.redirect_to', '/admin/dashboard')
            ->assertCookie('access_token');
    }

    public function test_suspended_user_cannot_login(): void
    {
        $vendor = User::factory()->suspended()->create([
            'password' => bcrypt('Password123!'),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => $vendor->email,
            'password' => 'Password123!',
        ]);

        $response->assertForbidden()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Your account is suspended.');
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        User::factory()->create([
            'password' => bcrypt('Password123!'),
            'email' => 'vendor@example.com',
        ]);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->postJson('/api/auth/login', [
                'email' => 'vendor@example.com',
                'password' => 'WrongPassword123!',
            ])->assertStatus(401);
        }

        $response = $this->postJson('/api/auth/login', [
            'email' => 'vendor@example.com',
            'password' => 'WrongPassword123!',
        ]);

        $response->assertStatus(429)
            ->assertJsonPath('success', false);
    }
}
