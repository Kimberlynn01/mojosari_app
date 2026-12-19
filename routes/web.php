<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

// Route For Admin

Route::prefix('dashboard')->middleware('auth')->name('dashboard.')->group(function () {
    // Dashboard Page
    Route::get('/', function () {
        return view('pages.dashboard.ecommerce');
    })->name('index');
    // UMKM Page
    // Actifity Page
    // Facility Page
    // Contributor Page
    // Government Page
    // Gallery Page


    Route::post('/logout', [AuthController::class, "logout"])->name('logout');

});


// Route For Guest

Route::prefix('/')->middleware('guest')->name('guest.')->group(function () {
    Route::view('/profil', 'landing.profil')->name('profil');
    Route::view('/potensi', 'landing.potensi')->name('potensi');
    Route::get('/umkm', [GuestController::class, 'umkm'])->name('umkm');
    Route::get('/kegiatan', [GuestController::class, 'kegiatan'])->name('kegiatan');
    Route::get('/fasilitas', [GuestController::class, 'fasilitas'])->name('fasilitas');
    Route::get('/galeri', [GuestController::class, 'galeri'])->name('galeri');

    // 404
    Route::fallback(function () {
        return view('pages.errors.error-404');
    });

    // Guest Page
    Route::get('/', [GuestController::class, 'index'])->name('index');

    // Authentication Page
    Route::prefix('admin')->name('auth.')->group(function() {
        // Login Page
        Route::get('/login', [AuthController::class, "index"])->name('login');
        Route::post('/login', [AuthController::class, "login"])->name('login.post');
        Route::get('/reset-password', [AuthController::class, "reset"])->name('reset');
    });
});
