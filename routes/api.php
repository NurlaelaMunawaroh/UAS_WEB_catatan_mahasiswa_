<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MataKuliahApiController;
use App\Http\Controllers\Api\TugasApiController;
use App\Http\Controllers\Api\MateriApiController;
use App\Http\Controllers\Api\CatatanApiController;
use App\Http\Controllers\Api\ProfileApiController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (SANCTUM)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // USER LOGIN DATA (INI WAJIB UNTUK FLUTTER DASHBOARD)
    Route::get('/user', function (Request $request) {
        return response()->json([
            'status' => true,
            'data' => $request->user()->load([
                'mataKuliah',
                'tugas',
                'materi',
                'catatan'
            ])
        ]);
    });

    // PROFILE
    Route::get('/profile', [ProfileApiController::class, 'index']);

    // CRUD API
    Route::apiResource('matakuliah', MataKuliahApiController::class);
    Route::apiResource('tugas', TugasApiController::class);
    Route::apiResource('materi', MateriApiController::class);
    Route::apiResource('catatan', CatatanApiController::class);

    // LOGOUT (PENTING)
    Route::post('/logout', [AuthController::class, 'logout']);
});