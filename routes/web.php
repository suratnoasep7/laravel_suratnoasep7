<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RumahSakitController;
use App\Http\Controllers\PasienController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('rumah-sakit.index');
    })->name('dashboard');

    // Routes Rumah Sakit
    Route::resource('rumah-sakit', RumahSakitController::class);
    Route::delete('/rumah-sakit/{id}/ajax', [RumahSakitController::class, 'destroyAjax'])->name('rumah-sakit.destroy.ajax');

    // Routes Pasien
    Route::resource('pasien', PasienController::class);
    Route::delete('/pasien/{id}/ajax', [PasienController::class, 'destroyAjax'])->name('pasien.destroy.ajax');
    Route::get('/pasien/filter/ajax', [PasienController::class, 'filterAjax'])->name('pasien.filter.ajax');
});
