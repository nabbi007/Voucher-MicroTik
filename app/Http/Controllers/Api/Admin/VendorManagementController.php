<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreVendorRequest;
use App\Http\Requests\Admin\UpdateVendorStatusRequest;
use App\Models\User;
use App\Services\Admin\VendorManagementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VendorManagementController extends Controller
{
    public function __construct(private VendorManagementService $vendorManagementService)
    {
    }

    /**
     * Create a new vendor account.
     */
    public function store(StoreVendorRequest $request): JsonResponse
    {
        $admin = $request->user();
        $vendor = $this->vendorManagementService->createVendor($admin, $request->validated());

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $vendor->id,
                'name' => $vendor->name,
                'email' => $vendor->email,
                'phone' => $vendor->phone,
                'status' => $vendor->status,
                'wallet_balance' => $vendor->wallet_balance,
            ],
            'message' => 'Vendor account created successfully.',
        ], 201);
    }

    /**
     * Update vendor status.
     */
    public function updateStatus(UpdateVendorStatusRequest $request, User $vendor): JsonResponse
    {
        $admin = $request->user();
        $updatedVendor = $this->vendorManagementService->updateVendorStatus(
            $admin,
            $vendor,
            $request->validated()['status']
        );

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $updatedVendor->id,
                'status' => $updatedVendor->status,
            ],
            'message' => 'Vendor status updated successfully.',
        ], 200);
    }
}

