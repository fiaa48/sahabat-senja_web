<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthMobileController;
use App\Http\Controllers\Api\DatalansiaController;
use App\Http\Controllers\Api\KondisiController;
use App\Http\Controllers\Api\JadwalAktivitasController;

// Public Routes
// 🔓 Public routes (tanpa login)
Route::post('/register', [AuthMobileController::class, 'register']);
Route::post('/login', [AuthMobileController::class, 'login']);
Route::post('/login/google', [AuthMobileController::class, 'loginWithGoogle']);

// CRUD Data Lansia
Route::apiResource('datalansia', DatalansiaController::class)->only(['index', 'store', 'show', 'update', 'destroy']);

// Kondisi Lansia
Route::get('/kondisi/{id_lansia}', [KondisiController::class, 'show']);
Route::post('/kondisi', [KondisiController::class, 'store']);
Route::get('/kondisi', [KondisiController::class, 'index']);
Route::get('/kondisi/today/{nama_lansia}/{tanggal}', [KondisiController::class, 'today']);
Route::get('/kondisi/riwayat/{nama_lansia}', [KondisiController::class, 'riwayatByNama']);

// Tambahan
Route::get('/datalansia/anak/{nama_anak}', [DatalansiaController::class, 'getByAnak']);

// Jadwal Aktivitas
Route::get('/jadwal', [JadwalAktivitasController::class, 'index']);
Route::post('/jadwal', [JadwalAktivitasController::class, 'store']);
Route::patch('/jadwal/{id}/completed', [JadwalAktivitasController::class, 'updateCompleted']);

// 🔐 Protected routes (perlu token Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthMobileController::class, 'logout']);
    Route::get('/user', [AuthMobileController::class, 'user']);

    // 📄 CRUD Data Lansia
    Route::get('/datalansia', [DatalansiaController::class, 'index']);
    Route::post('/datalansia', [DatalansiaController::class, 'store']);
    Route::get('/datalansia/{id}', [DatalansiaController::class, 'show']);
    Route::put('/datalansia/{id}', [DatalansiaController::class, 'update']);
    Route::delete('/datalansia/{id}', [DatalansiaController::class, 'destroy']);

    Route::post('/kondisi', [KondisiController::class, 'store']);
    Route::get('/kondisi/{id_lansia}', [KondisiController::class, 'show']);
    Route::get('/ping', function () {
    return response()->json(['message' => 'API Connected']);
});
});
