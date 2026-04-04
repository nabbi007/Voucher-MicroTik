<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Admin\VendorManagementController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Vendor\DashboardController;
use App\Http\Controllers\Api\Vendor\PinController;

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

Route::prefix('vendor')
    ->middleware(['auth:sanctum', 'active.user', 'role:vendor'])
    ->group(function () {
        Route::post('/pin/setup', [PinController::class, 'setup']);
        Route::post('/pin/update', [PinController::class, 'update']);
        Route::post('/pin/verify', [PinController::class, 'verify']);

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->middleware('vendor.pin.set');
    });

Route::prefix('admin')
    ->middleware(['auth:sanctum', 'active.user', 'role:super_admin'])
    ->group(function () {
        Route::post('/vendors', [VendorManagementController::class, 'store']);
        Route::patch('/vendors/{vendor}/status', [VendorManagementController::class, 'updateStatus']);
    });
