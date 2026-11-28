<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /**
     * Return full catalog as JSON — categories with their available menu items.
     * Optional filter by category slug: GET /api/catalog?category={slug}
     */
    public function index(Request $request): JsonResponse
    {
        $query = Category::query();

        if ($slug = $request->query('category')) {
            $query->where('slug', $slug);
        }

        $categories = $query->with(['menuItems' => function ($q) {
            $q->where('is_available', true)
              ->orderBy('name')
              ->select(['id', 'category_id', 'name', 'description', 'price', 'stall_name', 'image_url', 'is_available']);
        }])
        ->orderBy('name')
        ->get(['id', 'name', 'slug', 'description']);

        $totalItems = $categories->sum(function ($cat) {
            return $cat->menuItems->count();
        });

        return response()->json([
            'stall'       => 'Kusina Ni Juan - Stall 3',
            'campus'      => 'UCLM',
            'total_items' => $totalItems,
            'categories'  => $categories,
            'generated'   => now()->toIso8601String(),
        ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
