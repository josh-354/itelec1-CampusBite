<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MenuItemController extends Controller
{
    /**
     * List all menu items (Admin catalog index).
     */
    public function index()
    {
        $menuItems = MenuItem::with('category')->orderBy('category_id')->orderBy('name')->get();
        return view('admin.menu.index', compact('menuItems'));
    }

    /**
     * Show the create form.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.menu.create', compact('categories'));
    }

    /**
     * Store a new menu item.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'         => 'required|string|min:2|max:100',
            'category_id'  => 'required|exists:categories,id',
            'description'  => 'nullable|string|max:500',
            'price'        => 'required|numeric|min:0.01|max:9999.99',
            'stall_name'   => 'nullable|string|max:100',
            'image_url'    => 'nullable|url|max:500',
            'is_available' => 'boolean',
        ], [
            'name.required'        => 'Item name is required.',
            'name.min'             => 'Item name must be at least 2 characters.',
            'category_id.required' => 'Please select a category.',
            'category_id.exists'   => 'The selected category does not exist.',
            'price.required'       => 'Price is required.',
            'price.numeric'        => 'Price must be a number.',
            'price.min'            => 'Price must be at least ₱0.01.',
            'image_url.url'        => 'Please enter a valid image URL.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.menu.create')
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        $data['is_available'] = $request->boolean('is_available', true);
        $data['stall_name'] = $data['stall_name'] ?? 'Kusina Ni Juan';

        MenuItem::create($data);

        return redirect()->route('admin.menu.index')
            ->with('success', "Menu item \"{$data['name']}\" created successfully.");
    }

    /**
     * Show the edit form.
     */
    public function edit(MenuItem $menuItem)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.menu.edit', compact('menuItem', 'categories'));
    }

    /**
     * Update an existing menu item.
     */
    public function update(Request $request, MenuItem $menuItem)
    {
        $validator = Validator::make($request->all(), [
            'name'         => 'required|string|min:2|max:100',
            'category_id'  => 'required|exists:categories,id',
            'description'  => 'nullable|string|max:500',
            'price'        => 'required|numeric|min:0.01|max:9999.99',
            'stall_name'   => 'nullable|string|max:100',
            'image_url'    => 'nullable|url|max:500',
            'is_available' => 'boolean',
        ], [
            'name.required'        => 'Item name is required.',
            'name.min'             => 'Item name must be at least 2 characters.',
            'category_id.required' => 'Please select a category.',
            'category_id.exists'   => 'The selected category does not exist.',
            'price.required'       => 'Price is required.',
            'price.numeric'        => 'Price must be a number.',
            'price.min'            => 'Price must be at least ₱0.01.',
            'image_url.url'        => 'Please enter a valid image URL.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.menu.edit', $menuItem->id)
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        $data['is_available'] = $request->boolean('is_available', false);
        $data['stall_name'] = $data['stall_name'] ?? 'Kusina Ni Juan';

        $menuItem->update($data);

        return redirect()->route('admin.menu.index')
            ->with('success', "Menu item \"{$menuItem->name}\" updated successfully.");
    }

    /**
     * Delete a menu item (POST form with confirmation).
     */
    public function destroy(MenuItem $menuItem)
    {
        $name = $menuItem->name;
        $menuItem->delete();

        return redirect()->route('admin.menu.index')
            ->with('success', "Menu item \"{$name}\" deleted successfully.");
    }
}
