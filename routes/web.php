<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\TempatController;

/*
|--------------------------------------------------------------------------
| WEB WISATA (PUBLIC)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/detail/{id}', [HomeController::class, 'detail'])->name('detail');
Route::get('/kategori/{id}', [HomeController::class, 'kategori'])->name('kategori');


/*
|--------------------------------------------------------------------------
| AUTH (LOGIN ADMIN)
|--------------------------------------------------------------------------
*/

Auth::routes();


/*
|--------------------------------------------------------------------------
| ADMIN (HARUS LOGIN)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->prefix('admin')->group(function(){

    // DASHBOARD
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');

    // ======================
    // KATEGORI (CRUD)
    // ======================

    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');

    Route::get('/kategori/create', [KategoriController::class, 'create'])->name('kategori.create');

    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');

    Route::get('/kategori/{id}/edit', [KategoriController::class, 'edit'])->name('kategori.edit');

    Route::put('/kategori/{id}', [KategoriController::class, 'update'])->name('kategori.update');

    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');


    // ======================
    // TEMPAT (CRUD)
    // ======================

    Route::get('/tempat', [TempatController::class, 'index'])->name('tempat.index');

    Route::get('/tempat/create', [TempatController::class, 'create'])->name('tempat.create');

    Route::post('/tempat', [TempatController::class, 'store'])->name('tempat.store');

    Route::get('/tempat/{id}/edit', [TempatController::class, 'edit'])->name('tempat.edit');

    Route::put('/tempat/{id}', [TempatController::class, 'update'])->name('tempat.update');

    Route::delete('/tempat/{id}', [TempatController::class, 'destroy'])->name('tempat.destroy');

});
