<?php

use Illuminate\Support\Facades\Route;
use App\Models\Housekeeper;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PenghuniController;
use App\Http\Controllers\HousekeeperController;
use App\Http\Controllers\InventarisController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kamar', KamarController::class);
    Route::resource('penghuni', PenghuniController::class);
    Route::resource('housekeeper', HousekeeperController::class);
    Route::resource('inventaris', InventarisController::class);
});
Route::get('/api/inventaris', function () {
    return \App\Models\Inventaris::all();
});

Route::get('/api/housekeeper', function () {
    return response()->json(
        Housekeeper::select(
            'id_housekeeper',
            'nama_staff',
            'tugas_kebersihan',
            'area_penanganan'
        )->get()
    );
});
Route::get('/api/kamar', function () {
    return \App\Models\Kamar::all();
});
