<?php

namespace App\Jobs;

use App\Models\MobileMoneyTransaction;
use App\Models\User;
use App\Services\Payments\PaystackService;
use App\Services\Wallet\WalletService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class InitiatePaystackTopUpJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $mobileMoneyTransactionId)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(PaystackService $paystackService, WalletService $walletService): void
    {
        /** @var MobileMoneyTransaction|null $momoTx */
        $momoTx = MobileMoneyTransaction::query()->find($this->mobileMoneyTransactionId);
        if (! $momoTx || $momoTx->status !== MobileMoneyTransaction::STATUS_PENDING) {
            return;
        }

        /** @var User|null $vendor */
        $vendor = User::query()->find($momoTx->vendor_id);
        if (! $vendor) {
            $walletService->failPendingTopUp($momoTx, 'Vendor not found.');
            return;
        }

        try {
            $result = $paystackService->initializeTopUp(
                $vendor->email,
                (float) $momoTx->amount,
                $momoTx->phone,
                $momoTx->network
            );

            $walletService->setGatewayReference($momoTx, $result['reference']);
        } catch (Throwable $e) {
            $walletService->failPendingTopUp($momoTx, 'Payment prompt initialization failed.');
            report($e);
        }
    }
}

