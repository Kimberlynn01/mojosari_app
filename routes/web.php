<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\UMKMController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\Dashboard\UMKMCategoriesController;
use App\Http\Controllers\Dashboard\UMKMImagesController;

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
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    // UMKM Page
    Route::prefix('umkm')->name('umkm.')->group(function() {
        Route::get('/', [UMKMController::class, 'index'])->name('index');
        Route::get('datatable', [UMKMController::class, 'datatable'])->name('datatable');
        Route::get('create', [UMKMController::class, 'create'])->name('create');
        Route::post('store', [UMKMController::class, 'store'])->name('store');
        Route::get('edit/{id}', [UMKMController::class, 'edit'])->name('edit');
        Route::patch('update/{id}', [UMKMController::class, 'update'])->name('update');
        Route::delete('delete', [UMKMController::class, 'delete'])->name('delete');

        // Prefix Kategori UMKM
        Route::prefix('categories')->name('categories.')->group(function() {
            Route::get('/', [UMKMCategoriesController::class, 'categories'])->name('index');
            Route::get('datatable', [UMKMCategoriesController::class, 'categoriesDatatable'])->name('datatable');
            Route::get('create', [UMKMCategoriesController::class, 'categoriesCreate'])->name('create');
            Route::post('store', [UMKMCategoriesController::class, 'categoriesStore'])->name('store');
            Route::get('edit/{id}', [UMKMCategoriesController::class, 'categoriesEdit'])->name('edit');
            Route::patch('update/{id}', [UMKMCategoriesController::class, 'categoriesUpdate'])->name('update');
            Route::delete('delete', [UMKMCategoriesController::class, 'categoriesDelete'])->name('delete');
        });

        Route::prefix('images')->name('images.')->group(function() {
            Route::get('/', [UMKMImagesController::class, 'images'])->name('index');
            Route::get('datatable', [UMKMImagesController::class, 'imagesDatatable'])->name('datatable');
            Route::get('edit/{id}', [UMKMImagesController::class, 'imagesEdit'])->name('edit');   // {id} = umkm_id
            Route::patch('update/{id}', [UMKMImagesController::class, 'imagesUpdate'])->name('update');
        });
    });
    // Actifity Page
    // Facility Page
    // Contributor Page
    // Government Page
    // Gallery Page


    Route::post('/logout', [AuthController::class, "logout"])->name('logout');

});


// Route For Guest

Route::prefix('/')->middleware('guest')->name('guest.')->group(function () {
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
