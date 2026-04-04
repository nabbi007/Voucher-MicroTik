<?php

namespace App\Services\Notifications;

use App\Models\User;
use Illuminate\Support\Facades\Log;

class SmsNotificationService
{
    /**
     * Send vendor onboarding SMS.
     *
     * This logs to a dedicated channel for now and can be swapped for
     * Hubtel/Paystack SMS gateway integration without changing call sites.
     */
    public function sendVendorOnboarding(User $vendor, string $temporaryPassword): void
    {
        Log::channel('stack')->info('Vendor onboarding SMS prepared', [
            'vendor_id' => $vendor->id,
            'phone' => $vendor->phone,
            'message' => sprintf(
                'Welcome %s. Login email: %s. Temporary password: %s',
                $vendor->name,
                $vendor->email,
                $temporaryPassword
            ),
        ]);
    }

    /**
     * Send top-up failure SMS.
     */
    public function sendTopUpFailure(User $vendor, string $reference, string $reason): void
    {
        Log::channel('stack')->info('Wallet top-up failure SMS prepared', [
            'vendor_id' => $vendor->id,
            'phone' => $vendor->phone,
            'message' => sprintf(
                'Top-up failed. Ref: %s. Reason: %s',
                $reference,
                $reason
            ),
        ]);
    }

    /**
     * Send manual wallet adjustment SMS.
     */
    public function sendWalletAdjustment(User $vendor, string $type, float $amount, string $reason): void
    {
        Log::channel('stack')->info('Wallet adjustment SMS prepared', [
            'vendor_id' => $vendor->id,
            'phone' => $vendor->phone,
            'message' => sprintf(
                'Wallet %s of %.2f applied. Reason: %s',
                $type,
                $amount,
                $reason
            ),
        ]);
    }
}
