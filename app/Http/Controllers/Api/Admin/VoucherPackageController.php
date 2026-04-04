<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ListVoucherPackagesRequest;
use App\Http\Requests\Admin\StoreVoucherPackageRequest;
use App\Http\Requests\Admin\UpdateVoucherPackageRequest;
use App\Models\VoucherPackage;
use App\Services\Admin\VoucherPackageService;
use Illuminate\Http\JsonResponse;

class VoucherPackageController extends Controller
{
    public function __construct(private VoucherPackageService $voucherPackageService)
    {
    }

    /**
     * Create package.
     */
    public function store(StoreVoucherPackageRequest $request): JsonResponse
    {
        $package = $this->voucherPackageService->create($request->user(), $request->validated());

        return response()->json([
            'success' => true,
            'data' => $this->transformPackage($package),
            'message' => 'Package created successfully.',
        ], 201);
    }

    /**
     * Update package fields or status.
     */
    public function update(UpdateVoucherPackageRequest $request, VoucherPackage $package): JsonResponse
    {
        $result = $this->voucherPackageService->update($request->user(), $package, $request->validated());

        return response()->json([
            'success' => true,
            'data' => [
                'package' => $this->transformPackage($result['package']),
                'warning' => $result['warning'],
            ],
            'message' => 'Package updated successfully.',
        ], 200);
    }

    /**
     * Analytics list with sold count and revenue.
     */
    public function index(ListVoucherPackagesRequest $request): JsonResponse
    {
        $packages = $this->voucherPackageService->analyticsList($request->validated());

        return response()->json([
            'success' => true,
            'data' => $packages->through(function (VoucherPackage $package) {
                return [
                    'id' => $package->id,
                    'name' => $package->name,
                    'duration_minutes' => $package->duration_minutes,
                    'wholesale_price' => $package->wholesale_price,
                    'status' => $package->status,
                    'total_sold' => (int) ($package->total_sold ?? 0),
                    'total_revenue' => number_format((float) ($package->total_revenue ?? 0), 2, '.', ''),
                ];
            }),
            'message' => 'Packages retrieved successfully.',
        ], 200);
    }

    /**
     * @return array<string, mixed>
     */
    private function transformPackage(VoucherPackage $package): array
    {
        return [
            'id' => $package->id,
            'name' => $package->name,
            'duration_minutes' => $package->duration_minutes,
            'wholesale_price' => $package->wholesale_price,
            'mikrotik_profile' => $package->mikrotik_profile,
            'data_cap_mb' => $package->data_cap_mb,
            'download_mbps' => $package->download_mbps,
            'upload_mbps' => $package->upload_mbps,
            'status' => $package->status,
        ];
    }
}

