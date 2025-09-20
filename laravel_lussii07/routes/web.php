<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\RumahSakitController;
use App\Http\Controllers\PasienController;


Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('rumah-sakit.index');
    })->name('home');

    Route::resource('rumah-sakit', RumahSakitController::class);

    Route::resource('pasien', PasienController::class);
    Route::get('pasien/filter/rumah-sakit', [PasienController::class, 'filterByRumahSakit'])
        ->name('pasien.filterByRumahSakit');
});
