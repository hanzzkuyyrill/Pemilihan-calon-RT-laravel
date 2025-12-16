<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\HomeController;
use App\Models\Setting;

Route::get('/', function () {
    $setting = Setting::first();
    return view('Home.index', compact('setting'));
})->name('homepage');



/*
|--------------------------------------------------------------------------
| AUTH (Login / Logout)
|--------------------------------------------------------------------------
*/
Route::controller(AuthController::class)->group(function () {

    // Pilihan login
    Route::get('/login', 'showLogin')->name('auth.choose');

    // Admin Login
    Route::get('/login/admin', 'showLoginAdmin')->name('auth.login.admin');
    Route::post('/login/admin/process', 'loginAdminProcess')
        ->name('auth.login.admin.process');

    // User Login (Pemilih)
    Route::get('/login/user', 'showLoginUser')->name('auth.login.user');
    Route::post('/login/user/process', 'loginUserProcess')
        ->name('auth.login.user.process');

    // Logout
    Route::post('/logout', 'logout')->name('auth.logout');
    Route::get('/logout', 'logout')->name('auth.logout.get');
});


/*
|--------------------------------------------------------------------------
| ADMIN AREA (prefix admin) — hanya untuk Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['isAdmin'])
    ->group(function () {

        // Dashboard admin
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | DATA WARGA (CRUD)
        |--------------------------------------------------------------------------
        */
        Route::get('/data-warga', [AdminController::class, 'dataWarga'])->name('data-warga');
        Route::get('/tambah-warga', [AdminController::class, 'createWarga'])->name('warga.create');
        Route::post('/store-warga', [AdminController::class, 'storeWarga'])->name('warga.store');
        Route::get('/edit-warga/{id}', [AdminController::class, 'editWarga'])->name('warga.edit');
        Route::put('/update-warga/{id}', [AdminController::class, 'updateWarga'])->name('warga.update');
        Route::delete('/delete-warga/{id}', [AdminController::class, 'deleteWarga'])->name('warga.delete');

        /*
        |--------------------------------------------------------------------------
        | DATA CALON RT (CRUD)
        |--------------------------------------------------------------------------
        */
        Route::get('/data-calon', [AdminController::class, 'dataCalon'])->name('data-calon');
        Route::get('/tambah-calon', [AdminController::class, 'createCalon'])->name('calon.create');
        Route::post('/store-calon', [AdminController::class, 'storeCalon'])->name('calon.store');
        Route::get('/edit-calon/{id}', [AdminController::class, 'editCalon'])->name('calon.edit');
        Route::put('/update-calon/{id}', [AdminController::class, 'updateCalon'])->name('calon.update');
        Route::delete('/delete-calon/{id}', [AdminController::class, 'deleteCalon'])->name('calon.delete');

        /*
        |--------------------------------------------------------------------------
        | HASIL VOTING ADMIN
        |--------------------------------------------------------------------------
        */
        Route::get('/jumlah-voting', [AdminController::class, 'jumlahVoting'])->name('jumlah-voting');

        /*
        |--------------------------------------------------------------------------
        | ✨ FITUR BARU — PENGATURAN WAKTU PEMILIHAN
        |--------------------------------------------------------------------------
        */
        Route::post('/set-waktu-voting', [AdminController::class, 'setWaktuVoting'])
            ->name('setWaktuVoting');
    });


/*
|--------------------------------------------------------------------------
| USER AREA — hanya untuk Pemilih/Warga
|--------------------------------------------------------------------------
*/
Route::prefix('user')
    ->name('user.')
    ->middleware(['isUser'])
    ->group(function () {

        // Dashboard user
        Route::get('/dashboard', [WargaController::class, 'index'])->name('dashboard');

        // Daftar kandidat
        Route::get('/vote', [WargaController::class, 'voteIndex'])->name('vote');

        // Detail kandidat
        Route::get('/vote/{id}', [WargaController::class, 'showCandidate'])->name('vote.show');

        // Submit pilihan
        Route::post('/vote/{id}', [WargaController::class, 'voteSubmit'])->name('vote.submit');

        // Hasil voting user
        Route::get('/jumlah-vote', [WargaController::class, 'voteResults'])->name('jumlahvote');
    });


/*
|--------------------------------------------------------------------------
| 🕒 ENDPOINT GLOBAL — GET WAKTU PEMILIHAN (AJAX Countdown JS)
|--------------------------------------------------------------------------
*/
Route::get('/get-election-time', [AdminController::class, 'getElectionTime'])
    ->name('get-election-time');
