<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\GalleryPageController;
use App\Http\Controllers\WeddingCalculatorController;
use App\Models\Gallery;
use App\Models\Package;
use Illuminate\Support\Facades\Route;

// Halaman publik
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::view('/tentang', 'tentang')->name('tentang');

Route::get('/paket', function () {
    $packages = Package::where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('name')
        ->get();

    return view('paket', compact('packages'));
})->name('paket');

Route::get('/paket/{slug}', function (string $slug) {
    $package = Package::where('slug', $slug)
        ->where('is_active', true)
        ->firstOrFail();

    $waUrl = 'https://wa.me/62895343552652?text='
        . rawurlencode(
            'Halo Fahira Wedding, saya ingin konsultasi mengenai '
            . $package->name . '.'
        );

    return view('detail-paket', [
        'package' => $package,
        'waUrl' => $waUrl,
    ]);
})->name('paket.detail');

Route::get('/galeri', [GalleryPageController::class, 'index'])->name('galeri');

// Wedding Calculator (bertahap)
Route::prefix('wedding-calculator')
    ->name('kalkulator.')
    ->controller(WeddingCalculatorController::class)
    ->group(function () {
        Route::get('/', 'intro')->name('intro');

        Route::get('/langkah/{step}', 'step')
            ->whereIn('step', [1, 2, 3])
            ->name('langkah');

        Route::post('/langkah/{step}', 'save')
            ->whereIn('step', [1, 2, 3])
            ->name('simpan');

        Route::get('/hasil', 'result')->name('hasil');

        Route::get('/hasil/pdf', 'pdf')
            ->middleware('throttle:20,1')
            ->name('pdf');
    });

Route::controller(\App\Http\Controllers\PaymentController::class)->name('bayar.')->group(function () {
    Route::get('/paket/{slug}/bayar', 'create')->name('create');
    Route::post('/paket/{slug}/bayar', 'store')->middleware('throttle:5,1')->name('store');
    Route::get('/pesanan/{order}', 'show')->name('show');
    Route::post('/pesanan/{order}/bukti', 'upload')->middleware('throttle:5,1')->name('bukti');
    Route::get('/wedding-calculator/bayar', 'createKalkulator')->name('kalkulator');
    Route::post('/wedding-calculator/bayar', 'storeKalkulator')->middleware('throttle:5,1')->name('kalkulator.store');
});

// Login admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.process');

    Route::middleware('admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('packages', PackageController::class)
            ->except(['show']);

        Route::resource('galleries', GalleryController::class)
            ->except(['show']);
       Route::controller(\App\Http\Controllers\Admin\OrderController::class)->name('orders.')->group(function () {
            Route::get('/histori', 'index')->name('index');
            Route::get('/histori/export', 'export')->name('export');
            Route::get('/histori/{order}', 'show')->name('show');
            Route::get('/histori/{order}/bukti', 'proof')->name('proof');
            Route::patch('/histori/{order}', 'update')->name('update');
            Route::delete('/histori/{order}', 'destroy')->name('destroy');
        });    
    });
});
