<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthMobileController;
use App\Http\Controllers\Api\DatalansiaController;
use App\Http\Controllers\Api\KondisiController;

/*
|--------------------------------------------------------------------------
| Public Routes (tanpa login)
|--------------------------------------------------------------------------
*/

// 🔓 Auth (tetap bisa diakses publik)
Route::post('/register', [AuthMobileController::class, 'register']);
Route::post('/login', [AuthMobileController::class, 'login']);
Route::post('/login/google', [AuthMobileController::class, 'loginWithGoogle']);

// 📋 CRUD Data Lansia (tanpa Sanctum)
Route::apiResource('datalansia', DatalansiaController::class)
    ->only(['index', 'store', 'show', 'update', 'destroy']);

// 📊 Kondisi Lansia (tanpa Sanctum)
Route::get('/kondisi/{id_lansia}', [KondisiController::class, 'show']);
Route::post('/kondisi', [KondisiController::class, 'store']);
Route::get('/kondisi', [KondisiController::class, 'index']);
Route::get('/kondisi/today/{nama_lansia}/{tanggal}', [KondisiController::class, 'today']);
Route::get('/kondisi/riwayat/{nama_lansia}', [KondisiController::class, 'riwayatByNama']);


/*
|--------------------------------------------------------------------------
| Protected Routes (opsional, nanti bisa diaktifin lagi)
|--------------------------------------------------------------------------
|
| Route::middleware('auth:sanctum')->group(function () {
|     Route::post('/logout', [AuthMobileController::class, 'logout']);
|     Route::get('/user', [AuthMobileController::class, 'user']);
| });
|
*/
