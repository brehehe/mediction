<?php

use App\Http\Controllers\API\OneHealth\Auth\AuthController;
use App\Http\Controllers\API\OneHealth\Deployment\PatientController;
use App\Http\Controllers\API\OneHealth\MasterData\RegionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/access-token', [AuthController::class, 'accessToken']);

Route::prefix('/master-data')->group(function() {
    Route::get('/province', [RegionController::class, 'getProvince']);
    Route::get('/city', [RegionController::class, 'getCity']);
    Route::get('/district', [RegionController::class, 'getDistrict']);
    Route::get('/sub-district', [RegionController::class, 'getSubDistrist']);
});

Route::prefix('/deployment')->group(function () {
    Route::post('create-patient', [PatientController::class, 'createPatient']);
    // Route::get('created-by-nik', [PatientController::class, 'createdByNIK']);
});


