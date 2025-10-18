<?php

use App\Http\Controllers\API\ReportApiController;
use App\Http\Controllers\API\LostandFoundApiController;
use App\Http\Controllers\API\AuthController; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// PASTIKAN DUA BARIS PUBLIC LAMA SUDAH TIDAK ADA DI SINI

// Rute Publik (Hanya untuk Login)
Route::post('/login', [AuthController::class, 'login'])->name('api.login'); 

// Rute Terlindungi (Memerlukan Token Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    
    // Semua rute di dalam blok ini sekarang TERLINDUNGI
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
    Route::get('reports', [ReportApiController::class, 'index']); // KINI TERLINDUNGI
    Route::get('lostandfound', [LostandFoundApiController::class, 'index']); // KINI TERLINDUNGI

    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});