<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\HakAksesController;
use App\Http\Controllers\DataSuhuController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| AUTH (bebas diakses)
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process')
    ->middleware('throttle:5,1');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/unauthorized', function () {
    return view('errors.unauthorized');
})->name('unauthorized');

/*
|--------------------------------------------------------------------------
| ROUTE WAJIB LOGIN
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/chart-data', [DashboardController::class, 'getChartData'])->name('dashboard.chart-data');
    Route::match(['get', 'post'], '/dashboard/export-pdf', [DashboardController::class, 'exportPdf'])->name('dashboard.export-pdf');




    // Data Suhu
    Route::get('/data-suhu', [DataSuhuController::class, 'index'])
        ->name('data-suhu.index')
        ->middleware('check.role:data-suhu.index');
    Route::post('/data-suhu/store', [DataSuhuController::class, 'store'])
        ->name('data-suhu.store')
        ->middleware('check.role:data-suhu.index');
    Route::post('/data-suhu/store-inline', [DataSuhuController::class, 'storeInline'])
        ->name('data-suhu.store.inline')
        ->middleware('check.role:data-suhu.index');
    Route::delete('/data-suhu/destroy/{id}', [DataSuhuController::class, 'destroy'])
        ->name('data-suhu.destroy')
        ->middleware('check.role:data-suhu.index');
    Route::get('/data-suhu/detail/{date}', [DataSuhuController::class, 'getDetailByDate'])
        ->name('data-suhu.detail')
        ->middleware('check.role:data-suhu.index');

    // Hak Akses
    Route::get('hak-akses', [HakAksesController::class, 'index'])
        ->name('hak-akses.index')
        ->middleware('check.role:hak-akses.index');
    Route::post('hak-akses', [HakAksesController::class, 'store'])
        ->name('hak-akses.store')
        ->middleware('check.role:hak-akses.index');

    // Manajemen Role, User, Unit
    Route::resource('manajemen-user', UserController::class)
        ->except(['create', 'show'])
        ->middleware('check.role:manajemen-user.index');
        
    Route::resource('manajemen-unit', UnitController::class)
        ->except(['create', 'show'])
        ->middleware('check.role:manajemen-unit.index');
        
    Route::resource('manajemen-role', RoleController::class)
        ->except(['create', 'show'])
        ->middleware('check.role:manajemen-role.index');

    // Master Data
    Route::get('/master-data/satuan', [App\Http\Controllers\SatuanController::class, 'index'])
        ->name('master-data.satuan')
        ->middleware('check.role:master-data.satuan');
    Route::post('/master-data/satuan', [App\Http\Controllers\SatuanController::class, 'store'])
        ->name('master-data.satuan.store')
        ->middleware('check.role:master-data.satuan');
    Route::put('/master-data/satuan/{id}', [App\Http\Controllers\SatuanController::class, 'update'])
        ->name('master-data.satuan.update')
        ->middleware('check.role:master-data.satuan');
    Route::delete('/master-data/satuan/{id}', [App\Http\Controllers\SatuanController::class, 'destroy'])
        ->name('master-data.satuan.destroy')
        ->middleware('check.role:master-data.satuan');

    Route::get('/master-data/jenis-suhu', [App\Http\Controllers\JenisSuhuController::class, 'index'])
        ->name('master-data.jenis-suhu')
        ->middleware('check.role:master-data.jenis-suhu');
    Route::post('/master-data/jenis-suhu', [App\Http\Controllers\JenisSuhuController::class, 'store'])
        ->name('master-data.jenis-suhu.store')
        ->middleware('check.role:master-data.jenis-suhu');
    Route::put('/master-data/jenis-suhu/{id}', [App\Http\Controllers\JenisSuhuController::class, 'update'])
        ->name('master-data.jenis-suhu.update')
        ->middleware('check.role:master-data.jenis-suhu');
    Route::delete('/master-data/jenis-suhu/{id}', [App\Http\Controllers\JenisSuhuController::class, 'destroy'])
        ->name('master-data.jenis-suhu.destroy')
        ->middleware('check.role:master-data.jenis-suhu');

    Route::get('/master-data/master-lokasi', [App\Http\Controllers\MasterLokasiController::class, 'index'])
        ->name('master-data.master-lokasi')
        ->middleware('check.role:master-data.master-lokasi');
    Route::post('/master-data/master-lokasi', [App\Http\Controllers\MasterLokasiController::class, 'store'])
        ->name('master-data.master-lokasi.store')
        ->middleware('check.role:master-data.master-lokasi');
    Route::put('/master-data/master-lokasi/{id}', [App\Http\Controllers\MasterLokasiController::class, 'update'])
        ->name('master-data.master-lokasi.update')
        ->middleware('check.role:master-data.master-lokasi');
    Route::delete('/master-data/master-lokasi/{id}', [App\Http\Controllers\MasterLokasiController::class, 'destroy'])
        ->name('master-data.master-lokasi.destroy')
        ->middleware('check.role:master-data.master-lokasi');
    Route::get('/master-data/lokasi', [App\Http\Controllers\LokasiController::class, 'index'])
        ->name('master-data.lokasi')
        ->middleware('check.role:master-data.lokasi');
    Route::post('/master-data/lokasi', [App\Http\Controllers\LokasiController::class, 'store'])
        ->name('master-data.lokasi.store')
        ->middleware('check.role:master-data.lokasi');
    Route::put('/master-data/lokasi/{id}', [App\Http\Controllers\LokasiController::class, 'update'])
        ->name('master-data.lokasi.update')
        ->middleware('check.role:master-data.lokasi');
    Route::delete('/master-data/lokasi/{id}', [App\Http\Controllers\LokasiController::class, 'destroy'])
        ->name('master-data.lokasi.destroy')
        ->middleware('check.role:master-data.lokasi');
    Route::get('/master-data/pengaturan-suhu', [App\Http\Controllers\SettingUnitSuhuController::class, 'index'])
        ->name('master-data.pengaturan-suhu')
        ->middleware('check.role:master-data.pengaturan-suhu');
    Route::post('/master-data/pengaturan-suhu', [App\Http\Controllers\SettingUnitSuhuController::class, 'store'])
        ->name('master-data.pengaturan-suhu.store')
        ->middleware('check.role:master-data.pengaturan-suhu');

});
