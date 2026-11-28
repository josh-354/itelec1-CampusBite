<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\AdminOrderController;

/*
|--------------------------------------------------------------------------
| Public Web Routes (CampusBite)
|--------------------------------------------------------------------------
*/

// Public Pages (Milestone 3)
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/menu', [PublicController::class, 'catalog'])->name('catalog');
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Orders & DB Transactions (Milestone 4)
Route::get('/orders/new', [OrderController::class, 'create'])->name('orders.create');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/track', [OrderController::class, 'track'])->name('orders.track');
Route::get('/orders/{reference}', [OrderController::class, 'show'])->name('orders.show');

/*
|--------------------------------------------------------------------------
| Admin Routes (Milestone 5)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Menu Catalog CRUD
    Route::get('/menu',                [MenuItemController::class, 'index'])->name('menu.index');
    Route::get('/menu/create',         [MenuItemController::class, 'create'])->name('menu.create');
    Route::post('/menu',               [MenuItemController::class, 'store'])->name('menu.store');
    Route::get('/menu/{menuItem}/edit',[MenuItemController::class, 'edit'])->name('menu.edit');
    Route::put('/menu/{menuItem}',     [MenuItemController::class, 'update'])->name('menu.update');
    Route::delete('/menu/{menuItem}',  [MenuItemController::class, 'destroy'])->name('menu.destroy');

    // Order Status Management
    Route::get('/orders',                          [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status',         [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
});
