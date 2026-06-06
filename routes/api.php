<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — PharmaDispo v1
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // ─── Auth (public) ────────────────────────────────────────────────
    Route::prefix('auth')->middleware('throttle:auth')->group(function () {
        Route::post('register', [\App\Http\Controllers\Api\V1\Auth\AuthController::class, 'register']);
        Route::post('login',    [\App\Http\Controllers\Api\V1\Auth\AuthController::class, 'login']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('logout', [\App\Http\Controllers\Api\V1\Auth\AuthController::class, 'logout']);
            Route::get('me',      [\App\Http\Controllers\Api\V1\Auth\AuthController::class, 'me']);
        });
    });

// ─── Routes publiques ─────────────────────────────────────────────
    Route::middleware('throttle:search')->group(function () {
        Route::get('pharmacies/duty/today',    [\App\Http\Controllers\Api\V1\PharmacyController::class, 'onDutyToday']);
        Route::get('pharmacies/nearby',        [\App\Http\Controllers\Api\V1\PharmacyController::class, 'nearby']);
        Route::get('pharmacies',               [\App\Http\Controllers\Api\V1\PharmacyController::class, 'index']);
        Route::get('pharmacies/{id}',          [\App\Http\Controllers\Api\V1\PharmacyController::class, 'show']);
        Route::get('medicines/categories',     [\App\Http\Controllers\Api\V1\MedicineController::class, 'categories']);
        Route::get('medicines/{id}/available', [\App\Http\Controllers\Api\V1\MedicineController::class, 'availablePharmacies']);
        Route::get('medicines',                [\App\Http\Controllers\Api\V1\MedicineController::class, 'index']);
        Route::get('medicines/{id}',           [\App\Http\Controllers\Api\V1\MedicineController::class, 'show']);
    });

    // ─── Routes protégées (token requis) ──────────────────────────────
    Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {

        // Pharmacien
        Route::prefix('pharmacy')->group(function () {
            Route::get('/',          [\App\Http\Controllers\Api\V1\PharmacyController::class, 'myPharmacy']);
            Route::put('/',          [\App\Http\Controllers\Api\V1\PharmacyController::class, 'update']);
            Route::get('stock',      [\App\Http\Controllers\Api\V1\StockController::class, 'index']);
            Route::post('stock',     [\App\Http\Controllers\Api\V1\StockController::class, 'store']);
            Route::put('stock/{id}', [\App\Http\Controllers\Api\V1\StockController::class, 'update']);
            Route::get('schedules',  [\App\Http\Controllers\Api\V1\ScheduleController::class, 'index']);
            Route::post('schedules', [\App\Http\Controllers\Api\V1\ScheduleController::class, 'store']);
            Route::delete('schedules/{id}', [\App\Http\Controllers\Api\V1\ScheduleController::class, 'destroy']);
            });

        // Admin
        Route::middleware('role:admin')->prefix('admin')->group(function () {
            Route::get('pharmacies',                [\App\Http\Controllers\Api\V1\Admin\PharmacyAdminController::class, 'index']);
            Route::put('pharmacies/{id}/verify',    [\App\Http\Controllers\Api\V1\Admin\PharmacyAdminController::class, 'verify']);
            Route::post('medicines',                [\App\Http\Controllers\Api\V1\MedicineController::class, 'store']);
            Route::put('medicines/{id}',            [\App\Http\Controllers\Api\V1\MedicineController::class, 'update']);
            Route::get('schedules/pending',         [\App\Http\Controllers\Api\V1\Admin\ScheduleAdminController::class, 'pending']);
            Route::put('schedules/{id}/confirm',    [\App\Http\Controllers\Api\V1\Admin\ScheduleAdminController::class, 'confirm']);
        });
    });
});