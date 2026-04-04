<?php

namespace App\Http\Controllers\Api\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Vendor\SetPinRequest;
use App\Http\Requests\Vendor\UpdatePinRequest;
use App\Http\Requests\Vendor\VerifyPinRequest;
use App\Services\Vendor\VendorPinService;
use Illuminate\Http\JsonResponse;

class PinController extends Controller
{
    public function __construct(private VendorPinService $vendorPinService)
    {
    }

    /**
     * Set initial PIN for vendor dashboard protection.
     */
    public function setup(SetPinRequest $request): JsonResponse
    {
        $vendor = $request->user();
        $this->vendorPinService->setInitialPin($vendor, $request->validated()['pin']);

        return response()->json([
            'success' => true,
            'data' => null,
            'message' => 'PIN setup successful.',
        ], 200);
    }

    /**
     * Update an existing PIN.
     */
    public function update(UpdatePinRequest $request): JsonResponse
    {
        $vendor = $request->user();
        $payload = $request->validated();

        $this->vendorPinService->updatePin($vendor, $payload['current_pin'], $payload['new_pin']);

        return response()->json([
            'success' => true,
            'data' => null,
            'message' => 'PIN updated successfully.',
        ], 200);
    }

    /**
     * Verify PIN for protected voucher actions.
     */
    public function verify(VerifyPinRequest $request): JsonResponse
    {
        $vendor = $request->user();
        $this->vendorPinService->verifyPin($vendor, $request->validated()['pin']);

        return response()->json([
            'success' => true,
            'data' => null,
            'message' => 'PIN verified.',
        ], 200);
    }
}

