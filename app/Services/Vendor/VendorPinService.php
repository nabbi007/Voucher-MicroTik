<?php

namespace App\Services\Vendor;

use App\Models\User;
use App\Services\Audit\AuditLogService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\HttpException;

class VendorPinService
{
    public function __construct(private AuditLogService $auditLogService)
    {
    }

    /**
     * Set initial vendor PIN.
     */
    public function setInitialPin(User $vendor, string $pin): void
    {
        if (! empty($vendor->pin)) {
            throw new HttpException(422, 'PIN is already set. Use the update endpoint.');
        }

        $vendor->pin = Hash::make($pin);
        $vendor->pin_failed_attempts = 0;
        $vendor->pin_locked_until = null;
        $vendor->save();

        $this->auditLogService->log($vendor, 'vendor.pin_set', 'vendor', $vendor->id);
    }

    /**
     * Update existing PIN after current PIN verification.
     */
    public function updatePin(User $vendor, string $currentPin, string $newPin): void
    {
        $this->assertPinIsSet($vendor);

        if (! Hash::check($currentPin, $vendor->pin)) {
            throw new HttpException(422, 'Current PIN is incorrect.');
        }

        $vendor->pin = Hash::make($newPin);
        $vendor->pin_failed_attempts = 0;
        $vendor->pin_locked_until = null;
        $vendor->save();

        $this->auditLogService->log($vendor, 'vendor.pin_updated', 'vendor', $vendor->id);
    }

    /**
     * Verify PIN and track failed attempts for reveal-protection lockout.
     */
    public function verifyPin(User $vendor, string $pin): void
    {
        $this->assertPinIsSet($vendor);

        if ($vendor->pin_locked_until && Carbon::now()->lt($vendor->pin_locked_until)) {
            throw new HttpException(423, 'PIN verification locked. Please try again later.');
        }

        if (! Hash::check($pin, $vendor->pin)) {
            $attempts = (int) $vendor->pin_failed_attempts + 1;
            $vendor->pin_failed_attempts = $attempts;

            if ($attempts >= 3) {
                $vendor->pin_locked_until = Carbon::now()->addMinutes(10);
                $vendor->pin_failed_attempts = 0;
            }

            $vendor->save();

            throw new HttpException(422, 'Invalid PIN.');
        }

        $vendor->pin_failed_attempts = 0;
        $vendor->pin_locked_until = null;
        $vendor->save();

        $this->auditLogService->log($vendor, 'vendor.pin_verified', 'vendor', $vendor->id);
    }

    private function assertPinIsSet(User $vendor): void
    {
        if (empty($vendor->pin)) {
            throw new HttpException(422, 'PIN is not set yet.');
        }
    }
}

