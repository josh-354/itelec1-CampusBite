<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;

class CatalogController extends Controller
{
    /**
     * Return full catalog as JSON — categories with their available menu items.
     * GET /api/catalog
     */
    public function index(): JsonResponse
    {
        $categories = Category::with(['menuItems' => function ($query) {
            $query->where('is_available', true)
                  ->orderBy('name')
                  ->select(['id', 'category_id', 'name', 'description', 'price', 'stall_name', 'image_url', 'is_available']);
        }])
        ->orderBy('name')
        ->get(['id', 'name', 'slug', 'description']);

        return response()->json([
            'stall'      => 'Kusina Ni Juan - Stall 3',
            'campus'     => 'UCLM',
            'categories' => $categories,
            'generated'  => now()->toIso8601String(),
        ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
