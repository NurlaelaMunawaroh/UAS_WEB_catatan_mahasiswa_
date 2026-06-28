<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\CatatanController;

/*
|--------------------------------------------------------------------------
| SPLASH SCREEN
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('splash');
});

/*
|--------------------------------------------------------------------------
| TOKEN SCREEN
|--------------------------------------------------------------------------
*/

Route::get('/token', function () {

    $words = [
        'KAMPUS',
        'MAHASISWA',
        'BELAJAR',
        'MATERI',
        'SEMESTER',
        'KULIAH',
        'TUGAS',
        'DOSEN',
        'JADWAL'
    ];

    $token = $words[array_rand($words)];

    session([
        'dynamic_token' => $token
    ]);

    return view('token', compact('token'));
});

/*
|--------------------------------------------------------------------------
| CEK TOKEN
|--------------------------------------------------------------------------
*/

Route::post('/cek-token', function () {

    $inputToken = strtoupper(
        trim(request('token'))
    );

    $sessionToken = strtoupper(
        session('dynamic_token')
    );

    if ($inputToken === $sessionToken) {

        session([
            'token_valid' => true
        ]);

        session()->forget('dynamic_token');

        return redirect('/login');
    }

    return back()->with(
        'error',
        'Token yang diketik salah'
    );
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| ROUTE YANG HARUS LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [
        DashboardController::class,
        'index'
    ])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [
        ProfileController::class,
        'edit'
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class,
        'update'
    ])->name('profile.update');

    Route::delete('/profile', [
        ProfileController::class,
        'destroy'
    ])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | MATA KULIAH
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'matakuliah',
        MataKuliahController::class
    );

    /*
    |--------------------------------------------------------------------------
    | TUGAS
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'tugas',
        TugasController::class
    );

    /*
    |--------------------------------------------------------------------------
    | MATERI
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'materi',
        MateriController::class
    );

    Route::get(
        '/materi/{id}/view',
        [MateriController::class, 'view']
    )->name('materi.view');

    Route::get(
        '/materi/{id}/download',
        [MateriController::class, 'download']
    )->name('materi.download');

    /*
    |--------------------------------------------------------------------------
    | CATATAN
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'catatan',
        CatatanController::class
    );
});