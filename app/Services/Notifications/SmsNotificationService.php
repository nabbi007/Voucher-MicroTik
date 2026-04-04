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
}

