<?php

namespace App\Http\Controllers\Api\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VoucherPackage;
use Illuminate\Http\JsonResponse;

class VoucherPackageStoreController extends Controller
{
    /**
     * List ACTIVE packages available to vendors.
     */
    public function index(): JsonResponse
    {
        $packages = VoucherPackage::query()
            ->where('status', VoucherPackage::STATUS_ACTIVE)
            ->orderBy('name')
            ->get()
            ->map(function (VoucherPackage $package) {
                return [
                    'id' => $package->id,
                    'name' => $package->name,
                    'duration_minutes' => $package->duration_minutes,
                    'wholesale_price' => $package->wholesale_price,
                    'mikrotik_profile' => $package->mikrotik_profile,
                    'data_cap_mb' => $package->data_cap_mb,
                    'download_mbps' => $package->download_mbps,
                    'upload_mbps' => $package->upload_mbps,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $packages,
            'message' => 'Available packages loaded.',
        ], 200);
    }
}

