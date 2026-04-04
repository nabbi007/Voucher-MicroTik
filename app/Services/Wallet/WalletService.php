<?php

namespace App\Services\Wallet;

use App\Models\MobileMoneyTransaction;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Services\Audit\AuditLogService;
use App\Services\Notifications\SmsNotificationService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpException;

class WalletService
{
    public function __construct(
        private AuditLogService $auditLogService,
        private SmsNotificationService $smsNotificationService
    ) {
    }

    /**
     * Create a pending MoMo transaction record.
     */
    public function createPendingTopUp(User $vendor, float $amount, string $network, string $phone): MobileMoneyTransaction
    {
        return MobileMoneyTransaction::query()->create([
            'vendor_id' => $vendor->id,
            'provider' => 'PAYSTACK',
            'network' => $network,
            'amount' => $amount,
            'phone' => $phone,
            'reference' => 'PENDING_'.Str::upper(Str::random(16)),
            'status' => MobileMoneyTransaction::STATUS_PENDING,
        ]);
    }

    /**
     * Update pending top-up with gateway reference.
     */
    public function setGatewayReference(MobileMoneyTransaction $tx, string $reference): void
    {
        $tx->reference = $reference;
        $tx->save();
    }

    /**
     * Mark pending top-up as failed and notify vendor.
     */
    public function failPendingTopUp(MobileMoneyTransaction $tx, string $reason): void
    {
        $tx->status = MobileMoneyTransaction::STATUS_FAILED;
        $tx->failure_reason = $reason;
        $tx->completed_at = now();
        $tx->save();

        $vendor = User::query()->find($tx->vendor_id);
        if ($vendor) {
            $this->smsNotificationService->sendTopUpFailure($vendor, $tx->reference, $reason);
        }
    }

    /**
     * Process Paystack webhook event.
     *
     * @param array<string, mixed> $payload
     */
    public function processPaystackWebhook(array $payload): void
    {
        $event = (string) ($payload['event'] ?? '');
        $data = (array) ($payload['data'] ?? []);
        $reference = (string) ($data['reference'] ?? '');

        if ($reference === '') {
            throw new HttpException(422, 'Webhook payload missing reference.');
        }

        /** @var MobileMoneyTransaction|null $momoTx */
        $momoTx = MobileMoneyTransaction::query()->where('reference', $reference)->first();
        if (! $momoTx) {
            throw new HttpException(404, 'Referenced top-up transaction not found.');
        }

        if ($event === 'charge.success') {
            $this->markTopUpSuccessful($momoTx);
            return;
        }

        if (in_array($event, ['charge.failed', 'charge.abandoned'], true)) {
            $reason = (string) ($data['gateway_response'] ?? 'Payment failed');
            $this->failPendingTopUp($momoTx, $reason);
        }
    }

    /**
     * Record manual credit/debit with immutable ledger row.
     */
    public function manualAdjust(User $admin, User $vendor, float $amount, string $reason): WalletTransaction
    {
        return DB::transaction(function () use ($admin, $vendor, $amount, $reason) {
            $lockedVendor = User::query()->lockForUpdate()->findOrFail($vendor->id);
            $before = (float) $lockedVendor->wallet_balance;
            $after = $before + $amount;

            if ($after < 0) {
                throw new HttpException(422, 'Insufficient wallet balance for debit adjustment.');
            }

            $lockedVendor->wallet_balance = $after;
            $lockedVendor->save();

            $type = $amount >= 0 ? WalletTransaction::TYPE_MANUAL_CREDIT : WalletTransaction::TYPE_MANUAL_DEBIT;

            $ledger = WalletTransaction::query()->create([
                'vendor_id' => $lockedVendor->id,
                'type' => $type,
                'amount' => abs($amount),
                'balance_before' => $before,
                'balance_after' => $after,
                'reference' => 'ADJ_'.Str::upper(Str::random(16)),
                'note' => $reason,
            ]);

            $this->auditLogService->log(
                $admin,
                'wallet.adjusted',
                'vendor',
                $lockedVendor->id,
                ['amount' => $amount, 'reason' => $reason, 'type' => $type]
            );

            $this->smsNotificationService->sendWalletAdjustment($lockedVendor, $type, abs($amount), $reason);

            return $ledger;
        });
    }

    /**
     * @param array<string, mixed> $filters
     */
    public function vendorLedger(User $vendor, array $filters): LengthAwarePaginator
    {
        return WalletTransaction::query()
            ->where('vendor_id', $vendor->id)
            ->when(
                $filters['type'] ?? null,
                fn (Builder $query, string $type) => $query->where('type', $type)
            )
            ->when(
                ($filters['date_from'] ?? null) && ($filters['date_to'] ?? null),
                fn (Builder $query) => $query->whereBetween('created_at', [
                    $filters['date_from'].' 00:00:00',
                    $filters['date_to'].' 23:59:59',
                ])
            )
            ->latest('id')
            ->paginate(20);
    }

    private function markTopUpSuccessful(MobileMoneyTransaction $momoTx): void
    {
        if ($momoTx->status === MobileMoneyTransaction::STATUS_SUCCESS) {
            return;
        }

        DB::transaction(function () use ($momoTx) {
            /** @var User $vendor */
            $vendor = User::query()->lockForUpdate()->findOrFail($momoTx->vendor_id);
            $before = (float) $vendor->wallet_balance;
            $after = $before + (float) $momoTx->amount;

            $vendor->wallet_balance = $after;
            $vendor->save();

            WalletTransaction::query()->firstOrCreate(
                ['reference' => $momoTx->reference],
                [
                    'vendor_id' => $vendor->id,
                    'type' => WalletTransaction::TYPE_TOP_UP,
                    'amount' => $momoTx->amount,
                    'balance_before' => $before,
                    'balance_after' => $after,
                    'note' => 'Paystack Mobile Money top-up',
                ]
            );

            $momoTx->status = MobileMoneyTransaction::STATUS_SUCCESS;
            $momoTx->completed_at = now();
            $momoTx->failure_reason = null;
            $momoTx->save();
        });
    }
}

