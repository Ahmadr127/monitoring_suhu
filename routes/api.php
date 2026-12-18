<?php

use App\Http\Controllers\Api\DeviceApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Device API (ESP32 sensors)
|--------------------------------------------------------------------------
| Each device uses its own SIMS user account: POST /api/login returns a
| Bearer token, then POST /api/data-suhu sends one pagi/sore reading set.
*/

Route::post('/login', [DeviceApiController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('api.login');

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::post('/logout', [DeviceApiController::class, 'logout'])->name('api.logout');
    Route::post('/data-suhu', [DeviceApiController::class, 'storeDataSuhu'])->name('api.data-suhu.store');
});
