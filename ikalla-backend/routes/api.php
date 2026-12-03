<?php

use App\Http\Controllers\Api\AlumniController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register-alumni', [AuthController::class, 'registerAlumni']);
Route::get('/verify-kta/{nomor_anggota}', [AlumniController::class, 'verifyPublic']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/alumni', [AlumniController::class, 'index']);
    Route::get('/alumni/stats', [AlumniController::class, 'stats']);
    Route::put('/alumni/{alumni}', [AlumniController::class, 'update']);

    Route::middleware('role:admin,pejabat')->group(function () {
        Route::post('/alumni', [AlumniController::class, 'store']);
        Route::patch('/alumni/{alumni}/verifikasi', [AlumniController::class, 'verifikasi']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::delete('/alumni/{alumni}', [AlumniController::class, 'destroy']);
    });
});