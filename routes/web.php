<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\OrderController;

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
