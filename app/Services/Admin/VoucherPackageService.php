<?php

namespace App\Services\Admin;

use App\Models\User;
use App\Models\Voucher;
use App\Models\VoucherPackage;
use App\Services\Audit\AuditLogService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class VoucherPackageService
{
    public function __construct(private AuditLogService $auditLogService)
    {
    }

    /**
     * Create a voucher package.
     *
     * @param array<string, mixed> $payload
     */
    public function create(User $admin, array $payload): VoucherPackage
    {
        $package = VoucherPackage::query()->create([
            'name' => $payload['name'],
            'duration_minutes' => $payload['duration_minutes'],
            'wholesale_price' => $payload['wholesale_price'],
            'mikrotik_profile' => $payload['mikrotik_profile'],
            'data_cap_mb' => $payload['data_cap_mb'] ?? null,
            'download_mbps' => $payload['download_mbps'] ?? null,
            'upload_mbps' => $payload['upload_mbps'] ?? null,
            'status' => VoucherPackage::STATUS_ACTIVE,
        ]);

        $this->auditLogService->log(
            $admin,
            'package.created',
            'voucher_package',
            $package->id,
            ['name' => $package->name]
        );

        return $package;
    }

    /**
     * Update a voucher package.
     *
     * @param array<string, mixed> $payload
     * @return array{package: VoucherPackage, warning: string|null}
     */
    public function update(User $admin, VoucherPackage $package, array $payload): array
    {
        $warning = null;
        $previousStatus = $package->status;

        $package->fill($payload);
        $package->save();

        if (
            isset($payload['status']) &&
            $payload['status'] === VoucherPackage::STATUS_INACTIVE &&
            $previousStatus !== VoucherPackage::STATUS_INACTIVE
        ) {
            $affectedCount = $this->countUnusedOrActiveVouchers($package);
            if ($affectedCount > 0) {
                $warning = sprintf(
                    'This package has %d UNUSED/ACTIVE vouchers. Existing vouchers remain valid.',
                    $affectedCount
                );
            }
        }

        $this->auditLogService->log(
            $admin,
            'package.updated',
            'voucher_package',
            $package->id,
            ['status' => $package->status]
        );

        return ['package' => $package, 'warning' => $warning];
    }

    /**
     * Return package analytics list.
     *
     * @param array<string, mixed> $filters
     */
    public function analyticsList(array $filters): LengthAwarePaginator
    {
        $from = $filters['date_from'] ?? null;
        $to = $filters['date_to'] ?? null;

        return VoucherPackage::query()
            ->when(
                $filters['status'] ?? null,
                fn (Builder $query, string $status) => $query->where('status', $status)
            )
            ->withCount(['batches as total_sold' => function (Builder $query) use ($from, $to) {
                $query->when(
                    $from && $to,
                    fn (Builder $dateQuery) => $dateQuery->whereBetween('created_at', [$from.' 00:00:00', $to.' 23:59:59'])
                );
            }])
            ->withSum(['batches as total_revenue' => function (Builder $query) use ($from, $to) {
                $query->when(
                    $from && $to,
                    fn (Builder $dateQuery) => $dateQuery->whereBetween('created_at', [$from.' 00:00:00', $to.' 23:59:59'])
                );
            }], 'total_cost')
            ->latest('id')
            ->paginate(20);
    }

    private function countUnusedOrActiveVouchers(VoucherPackage $package): int
    {
        return Voucher::query()
            ->whereIn('status', [Voucher::STATUS_UNUSED, Voucher::STATUS_ACTIVE])
            ->whereHas('batch', function (Builder $query) use ($package) {
                $query->where('package_id', $package->id);
            })
            ->count();
    }
}

