<?php

namespace App\Services\Admin;

use App\Models\User;
use App\Services\Audit\AuditLogService;
use App\Services\Notifications\SmsNotificationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\HttpException;

class VendorManagementService
{
    public function __construct(
        private SmsNotificationService $smsNotificationService,
        private AuditLogService $auditLogService
    ) {
    }

    /**
     * Create a vendor account.
     *
     * @param array<string, string> $payload
     */
    public function createVendor(User $admin, array $payload): User
    {
        return DB::transaction(function () use ($admin, $payload) {
            $vendor = User::query()->create([
                'name' => $payload['name'],
                'email' => strtolower($payload['email']),
                'phone' => $payload['phone'],
                'password' => Hash::make($payload['temporary_password']),
                'role' => User::ROLE_VENDOR,
                'status' => User::STATUS_ACTIVE,
                'wallet_balance' => 0,
            ]);

            $this->smsNotificationService->sendVendorOnboarding($vendor, $payload['temporary_password']);

            $this->auditLogService->log(
                $admin,
                'vendor.created',
                'vendor',
                $vendor->id,
                ['email' => $vendor->email, 'phone' => $vendor->phone]
            );

            return $vendor;
        });
    }

    /**
     * Change vendor status to ACTIVE or SUSPENDED.
     */
    public function updateVendorStatus(User $admin, User $vendor, string $status): User
    {
        if ($vendor->role !== User::ROLE_VENDOR) {
            throw new HttpException(422, 'Target user is not a vendor.');
        }

        $vendor->status = $status;
        $vendor->save();

        $this->auditLogService->log(
            $admin,
            'vendor.status_updated',
            'vendor',
            $vendor->id,
            ['status' => $status]
        );

        return $vendor;
    }
}

