<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\DistrictController;
use App\Http\Controllers\Api\ProvinceController;
use Illuminate\Support\Facades\Route;

// Autentikasi
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');
    Route::post('refresh', [AuthController::class, 'refresh']);

    Route::middleware('auth:api')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

// Semua endpoint di bawah wajib login (auth:api): tanpa token / token rusak -> 401
Route::middleware('auth:api')->group(function () {

    // ---- Province ----
    // Semua user yang login boleh membaca
    Route::apiResource('provinces', ProvinceController::class)
        ->only(['index', 'show']);

    // Hanya admin yang boleh menulis
    Route::apiResource('provinces', ProvinceController::class)
        ->except(['index', 'show'])
        ->middleware('can:manage-provinces');

    // ---- City ----
    Route::get('provinces/{province}/cities', [CityController::class, 'byProvince']);

    Route::apiResource('cities', CityController::class)
        ->only(['index', 'show']);

    // Admin dan operator yang boleh menulis
    Route::apiResource('cities', CityController::class)
        ->except(['index', 'show'])
        ->middleware('can:manage-regions');

    // Hanya admin yang boleh memulihkan
    Route::post('cities/{id}/restore', [CityController::class, 'restore'])
        ->middleware('can:restore-regions');

    // ---- District ----
    Route::get('cities/{city}/districts', [DistrictController::class, 'byCity']);

    Route::apiResource('districts', DistrictController::class)
        ->only(['index', 'show']);

    // Admin dan operator yang boleh menulis
    Route::apiResource('districts', DistrictController::class)
        ->except(['index', 'show'])
        ->middleware('can:manage-regions');

    // Hanya admin yang boleh memulihkan
    Route::post('districts/{id}/restore', [DistrictController::class, 'restore'])
        ->middleware('can:restore-regions');
});