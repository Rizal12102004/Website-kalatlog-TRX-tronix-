<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;


// =========================================================
// ROUTE FOTO (melayani file dari storage/app/public)
// Dipakai jika symlink public/storage tidak berfungsi
// =========================================================

Route::get('/storage/{path}', function (string $path) {

    // Folder dasar tempat foto disimpan
    $base = realpath(storage_path('app/public'));

    // Lokasi file yang diminta (realpath juga membuang ../)
    $file = realpath($base . DIRECTORY_SEPARATOR . $path);

    // File harus ada, berupa file, dan tetap berada di dalam folder dasar
    if (
        $file === false ||
        ! str_starts_with($file, $base . DIRECTORY_SEPARATOR) ||
        ! is_file($file)
    ) {
        abort(404);
    }

    return response()->file($file, [
        'Cache-Control' => 'public, max-age=86400',
    ]);

})->where('path', '.*')->name('storage.file');


// =========================================================
// DASHBOARD / HALAMAN SELAMAT DATANG
// =========================================================

Route::get(
    '/',
    function () {
        return view('dashboard');
    }
)->name('home');


// =========================================================
// KATALOG PRODUK - PELANGGAN
// =========================================================

Route::get(
    '/katalog',
    [ProductController::class, 'index']
)->name('katalog');

// DETAIL PRODUK - PELANGGAN
Route::get(
    '/katalog/{product}',
    [ProductController::class, 'show']
)->where('product', '[0-9]+')
 ->name('katalog.show');


// =========================================================
// LOGIN
// =========================================================

Route::get(
    '/login',
    [AuthController::class, 'showLogin']
)->name('login');

Route::post(
    '/login',
    [AuthController::class, 'login']
)->name('login.process');


// =========================================================
// LOGOUT
// =========================================================

Route::post(
    '/logout',
    [AuthController::class, 'logout']
)->name('logout');


// =========================================================
// PESAN PRODUK - PELANGGAN
// =========================================================

Route::get(
    '/pesan/{product}',
    [OrderController::class, 'create']
)->name('orders.create');

Route::post(
    '/pesan/{product}',
    [OrderController::class, 'store']
)->name('orders.store');


// =========================================================
// HALAMAN ADMIN
// =========================================================

Route::middleware([
    'auth',
    'admin'
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // KELOLA PRODUK
        Route::get(
            '/produk',
            [ProductController::class, 'adminIndex']
        )->name('products.index');

        // TAMBAH PRODUK
        Route::get(
            '/produk/tambah',
            [ProductController::class, 'create']
        )->name('products.create');

        Route::post(
            '/produk',
            [ProductController::class, 'store']
        )->name('products.store');

        // EDIT PRODUK
        Route::get(
            '/produk/{product}/edit',
            [ProductController::class, 'edit']
        )->name('products.edit');

        Route::put(
            '/produk/{product}',
            [ProductController::class, 'update']
        )->name('products.update');

        // HAPUS PRODUK
        Route::delete(
            '/produk/{product}',
            [ProductController::class, 'destroy']
        )->name('products.destroy');

        // PROFIL ADMIN
        Route::get(
            '/profil',
            [ProfileController::class, 'index']
        )->name('profile');

        Route::post(
            '/profil',
            [ProfileController::class, 'update']
        )->name('profile.update');

        Route::post(
            '/profil/password',
            [ProfileController::class, 'updatePassword']
        )->name('profile.password');
    });