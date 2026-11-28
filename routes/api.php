<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CatalogController;

/*
|--------------------------------------------------------------------------
| API Routes (CampusBite - Milestone 5)
|--------------------------------------------------------------------------
*/

// JSON Catalog endpoint — returns all categories with their available menu items
Route::get('/catalog', [CatalogController::class, 'index']);
