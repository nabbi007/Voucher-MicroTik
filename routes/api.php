<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Admin\VoucherPackageController;
use App\Http\Controllers\Api\Admin\VendorManagementController;
use App\Http\Controllers\Api\Admin\WalletAdjustmentController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Vendor\DashboardController;
use App\Http\Controllers\Api\Vendor\PinController;
use App\Http\Controllers\Api\Vendor\VoucherPackageStoreController;
use App\Http\Controllers\Api\Vendor\WalletController;
use App\Http\Controllers\Api\Webhooks\PaystackWebhookController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware(['auth:sanctum', 'active.user']);
});

Route::post('/webhooks/paystack', [PaystackWebhookController::class, 'handle'])->middleware('throttle:5,1');

Route::prefix('vendor')
    ->middleware(['auth:sanctum', 'active.user', 'role:vendor'])
    ->group(function () {
        Route::post('/pin/setup', [PinController::class, 'setup']);
        Route::post('/pin/update', [PinController::class, 'update']);
        Route::post('/pin/verify', [PinController::class, 'verify']);

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->middleware('vendor.pin.set');
        Route::get('/packages', [VoucherPackageStoreController::class, 'index']);
        Route::post('/wallet/topups', [WalletController::class, 'initiateTopUp']);
        Route::get('/wallet/transactions', [WalletController::class, 'transactions']);
    });

Route::prefix('admin')
    ->middleware(['auth:sanctum', 'active.user', 'role:super_admin'])
    ->group(function () {
        Route::post('/vendors', [VendorManagementController::class, 'store']);
        Route::patch('/vendors/{vendor}/status', [VendorManagementController::class, 'updateStatus']);
        Route::get('/packages', [VoucherPackageController::class, 'index']);
        Route::post('/packages', [VoucherPackageController::class, 'store']);
        Route::patch('/packages/{package}', [VoucherPackageController::class, 'update']);
        Route::post('/vendors/{vendor}/wallet-adjustments', [WalletAdjustmentController::class, 'store']);
    });
