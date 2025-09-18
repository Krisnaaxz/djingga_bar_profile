<?php

use App\Http\Controllers\GalleryController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TestimonialController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');//ambil data profile //post kirim data profile
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');//update data profile atau put
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');//hapus data profile
});

//GET or VIEW
//Route::resource('menu', MenuController::class);
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');//view menu
Route::get('/testimoni', [TestimonialController::class, 'index'])->name('testimoni.index');//view testimoni
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');//view gallery

//POST, PUT, DELETE
Route::post('/tambah-menu', [MenuController::class, 'store'])->name('menu.store');//simpan data menu



require __DIR__.'/auth.php';