<?php

use App\Http\Controllers\GalleryController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TestimonialController;
use App\Models\Menu;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//admin
Route::get('/admin', function () {
    $menus = Menu::all();
    $testimonials = Testimonial::all();
    return view('admin.dashboard', compact(['menus', 'testimonials']));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');//ambil data profile //post kirim data profile
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');//update data profile atau put
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');//hapus data profile
});

//about
Route::get('/about', function () {
    return view('about.index');
});

//Route::resource('menu', MenuController::class);
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');//view gallery

//MENU
//POST, PUT, DELETE
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');//view menu
Route::post('/tambah-menu', [MenuController::class, 'store'])->name('menu.store');//simpan data menu
Route::get('/menu/{id}', [MenuController::class, 'show'])->name('menu.show');//view detail menu
Route::put('/menu', [MenuController::class, 'update'])->name('menu.update');//edit detail menu
Route::delete('/hapus-menu/{id}', [MenuController::class, 'destroy'])->name('menu.destroy');//hapus data menu
Route::post('/signature-menu/{id}', [MenuController::class, 'toggleSignature'])->name('menu.toggleSignature');//toggle signature menu

//TESTIMONIAL
Route::get('/testimoni', [TestimonialController::class, 'index'])->name('testimoni.index');
Route::post('/testimoni', [TestimonialController::class, 'store'])->name('testimoni.store');
Route::get('/testimoni/{id}', [TestimonialController::class, 'show'])->name('testimoni.show');
Route::put('/testimoni/{id}', [TestimonialController::class, 'update'])->name('testimoni.update');
Route::delete('/testimoni/{id}', [TestimonialController::class, 'destroy'])->name('testimoni.destroy');

require __DIR__.'/auth.php';
