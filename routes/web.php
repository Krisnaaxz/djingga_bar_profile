<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\GalleryController;
use App\Models\Menu;
use App\Models\Testimonial;
use App\Models\Gallery;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

//admin
Route::get('/admin', function () {
    $menus = Menu::all();
    $testimonials = Testimonial::all();
    $galleries = Gallery::all();
    return view('admin.dashboard', compact(['menus', 'testimonials', 'galleries']));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');//ambil data profile //post kirim data profile
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');//update data profile atau put
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');//hapus data profile
});

//guest-about
Route::get('/about', function () {
    return view('about.index');
})->name('about');
//guest-contact
Route::get('/contact', function () {
    return view('contact.index');
})->name('contact');

//MENU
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

//GALLERY
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');//view gallery
Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');//simpan data gallery
Route::get('/gallery/{id}', [GalleryController::class, 'show'])->name('gallery.show');//view detail gallery
Route::put('/gallery/{id}', [GalleryController::class, 'update'])->name('gallery.update');//edit data gallery
Route::delete('/gallery/{id}', [GalleryController::class, 'destroy'])->name('gallery.destroy');//hapus data gallery


require __DIR__.'/auth.php';
