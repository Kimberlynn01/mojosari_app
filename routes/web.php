<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dashboard\ActivityCategoriesController;
use App\Http\Controllers\Dashboard\ActivityController;
use App\Http\Controllers\Dashboard\ActivityImagesController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\FacilityController;
use App\Http\Controllers\Dashboard\UMKMController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\Dashboard\UMKMCategoriesController;
use App\Http\Controllers\Dashboard\UMKMImagesController;
use App\Http\Controllers\Dashboard\FacilityCategoriesController;
use App\Http\Controllers\Dashboard\FacilityImagesController;
use App\Http\Controllers\Dashboard\GalleryController;
use App\Http\Controllers\Dashboard\InsitutionController;
use App\Http\Controllers\Dashboard\ProfileController;
use Symfony\Component\HttpKernel\Profiler\Profile;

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
            Route::get('edit/{id}', [UMKMImagesController::class, 'imagesEdit'])->name('edit');
            Route::patch('update/{id}', [UMKMImagesController::class, 'imagesUpdate'])->name('update');
        });
    });
    // Actifity Page
    Route::prefix('activity')->name('activity.')->group(function() {
        Route::get('/', [ActivityController::class, 'index'])->name('index');
        Route::get('datatable', [ActivityController::class, 'datatable'])->name('datatable');
        Route::get('create', [ActivityController::class, 'create'])->name('create');
        Route::post('store', [ActivityController::class, 'store'])->name('store');
        Route::get('edit/{id}', [ActivityController::class, 'edit'])->name('edit');
        Route::patch('update/{id}', [ActivityController::class, 'update'])->name('update');
        Route::delete('delete', [ActivityController::class, 'delete'])->name('delete');

        Route::prefix('categories')->name('categories.')->group(function() {
            Route::get('/', [ActivityCategoriesController::class, 'categories'])->name('index');
            Route::get('datatable', [ActivityCategoriesController::class, 'categoriesDatatable'])->name('datatable');
            Route::get('create', [ActivityCategoriesController::class, 'categoriesCreate'])->name('create');
            Route::post('store', [ActivityCategoriesController::class, 'categoriesStore'])->name('store');
            Route::get('edit/{id}', [ActivityCategoriesController::class, 'categoriesEdit'])->name('edit');
            Route::patch('update/{id}', [ActivityCategoriesController::class, 'categoriesUpdate'])->name('update');
            Route::delete('delete', [ActivityCategoriesController::class, 'categoriesDelete'])->name('delete');
        });

        Route::prefix('images')->name('images.')->group(function() {
            Route::get('/', [ActivityImagesController::class, 'images'])->name('index');
            Route::get('datatable', [ActivityImagesController::class, 'imagesDatatable'])->name('datatable');
            Route::get('edit/{id}', [ActivityImagesController::class, 'imagesEdit'])->name('edit');
            Route::patch('update/{id}', [ActivityImagesController::class, 'imagesUpdate'])->name('update');
        });
    });


    // Facility Page
    Route::prefix('facility')->name('facility.')->group(function() {
        Route::get('/', [FacilityController::class, 'index'])->name('index');
        Route::get('datatable', [FacilityController::class, 'datatable'])->name('datatable');
        Route::get('create', [FacilityController::class, 'create'])->name('create');
        Route::post('store', [FacilityController::class, 'store'])->name('store');
        Route::get('edit/{id}', [FacilityController::class, 'edit'])->name('edit');
        Route::patch('update/{id}', [FacilityController::class, 'update'])->name('update');
        Route::delete('delete', [FacilityController::class, 'delete'])->name('delete');

        Route::prefix('categories')->name('categories.')->group(function() {
            Route::get('/', [FacilityCategoriesController::class, 'categories'])->name('index');
            Route::get('datatable', [FacilityCategoriesController::class, 'categoriesDatatable'])->name('datatable');
            Route::get('create', [FacilityCategoriesController::class, 'categoriesCreate'])->name('create');
            Route::post('store', [FacilityCategoriesController::class, 'categoriesStore'])->name('store');
            Route::get('edit/{id}', [FacilityCategoriesController::class, 'categoriesEdit'])->name('edit');
            Route::patch('update/{id}', [FacilityCategoriesController::class, 'categoriesUpdate'])->name('update');
            Route::delete('delete', [FacilityCategoriesController::class, 'categoriesDelete'])->name('delete');
        });

        Route::prefix('images')->name('images.')->group(function() {
            Route::get('/', [FacilityImagesController::class, 'images'])->name('index');
            Route::get('datatable', [FacilityImagesController::class, 'imagesDatatable'])->name('datatable');
            Route::get('edit/{id}', [FacilityImagesController::class, 'imagesEdit'])->name('edit');
            Route::patch('update/{id}', [FacilityImagesController::class, 'imagesUpdate'])->name('update');
        });
    });

    // Institution Page
    Route::prefix('struktural')->name('structural.')->group(function () {
        Route::get('/', [InsitutionController::class, 'index'])->name('index');
        Route::get('/datatable', [InsitutionController::class, 'datatable'])->name('datatable');
        Route::get('/create', [InsitutionController::class, 'create'])->name('create');
        Route::post('/store', [InsitutionController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [InsitutionController::class, 'edit'])->name('edit');
        Route::patch('/update/{id}', [InsitutionController::class, 'update'])->name('update');
        Route::delete('/delete', [InsitutionController::class, 'delete'])->name('delete');
    });


    // Gallery Page
    Route::prefix('gallery')->name('gallery.')->group(function() {
        Route::get('/', [GalleryController::class, 'index'])->name('index');
        Route::get('datatable', [GalleryController::class, 'datatable'])->name('datatable');
        Route::get('create', [GalleryController::class, 'create'])->name('create');
        Route::post('store', [GalleryController::class, 'store'])->name('store');
        Route::get('edit/{id}', [GalleryController::class, 'edit'])->name('edit');
        Route::patch('update/{id}', [GalleryController::class, 'update'])->name('update');
        Route::delete('delete', [GalleryController::class, 'delete'])->name('delete');
    });

    // User Profile
    Route::prefix('/profile')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('index');
    Route::patch('/update', [ProfileController::class, 'update'])->name('update');
    Route::patch('/password', [ProfileController::class, 'updatePassword'])->name('password');
    Route::delete('/destroy', [ProfileController::class, 'destroy'])->name('destroy');
});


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
