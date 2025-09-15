<?php
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
use App\Admin\Controllers\ReservationController;
use App\Admin\Controllers\MenuController;
use App\Http\Controllers\PublicMenuController;
Route::get('/menu', [PublicMenuController::class, 'index']);
Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
Route::get('/', [PageController::class, 'main'])->name('main');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/service', [PageController::class, 'service'])->name('service');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/reservation', [PageController::class, 'reservation'])->name('reservation');
Route::get('/our_team',[PageController::class, 'our_team'])->name('our_team');
Route::get('/testimonial',[PageController::class, 'testimonial'])->name('testimonial');
Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
Route::get('/menu', [MenuController::class, 'index'])->name('menu');
Route::get('/admin/menu/create', [MenuController::class, 'createMenu'])->name('admin.menu.create');
Route::post('/admin/menu', [MenuController::class, 'storeMenu'])->name('admin.menu.store');

Route::prefix('admin')->group(function () {
    Route::get('/reservations', [ReservationController::class, 'index'])->name('admin.reservations.index');
    Route::get('/reservations/create', [ReservationController::class, 'create'])->name('admin.reservations.create');
    Route::post('/reservations', [ReservationController::class, 'store'])->name('admin.reservations.store');
    Route::get('/reservations/{reservation}/edit', [ReservationController::class, 'edit'])->name('admin.reservations.edit');
    Route::put('/reservations/{reservation}', [ReservationController::class, 'update'])->name('admin.reservations.update');
    Route::delete('/reservations/{reservation}', [ReservationController::class, 'destroy'])->name('admin.reservations.destroy');
});


