<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Display the Home page.
     */
    public function home()
    {
        $featuredItems = MenuItem::with('category')
            ->where('is_available', true)
            ->latest()
            ->take(6)
            ->get();

        $categories = Category::withCount('menuItems')->get();

        return view('pages.home', compact('featuredItems', 'categories'));
    }

    /**
     * Display the About page.
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Display the Catalog (Menu) page with search and category filter.
     */
    public function catalog(Request $request)
    {
        $categories = Category::all();
        $selectedCategory = $request->query('category');
        $search = $request->query('search');

        $query = MenuItem::with('category');

        if (!empty($selectedCategory)) {
            $query->whereHas('category', function ($q) use ($selectedCategory) {
                $q->where('slug', $selectedCategory);
            });
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        $items = $query->paginate(9)->withQueryString();

        return view('pages.catalog', compact('items', 'categories', 'selectedCategory', 'search'));
    }
}
