<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\MenuItem;

class MenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $silog = Category::where('slug', 'silog-meals')->first();
        $value = Category::where('slug', 'value-meals')->first();
        $snacks = Category::where('slug', 'snacks-merienda')->first();
        $drinks = Category::where('slug', 'beverages-refreshers')->first();

        $items = [
            // Silog Meals
            [
                'category_id' => $silog->id,
                'name' => 'Tapsilog Special',
                'description' => 'Marinated savory beef tapa served with garlic fried rice and sunny-side egg.',
                'price' => 75.00,
                'stall_name' => 'Kusina Ni Juan (Stall 3)',
                'is_available' => true,
                'image_url' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop&q=60',
            ],
            [
                'category_id' => $silog->id,
                'name' => 'Tocilog',
                'description' => 'Sweet cured pork tocino with garlic sinangag and fried egg.',
                'price' => 65.00,
                'stall_name' => 'Kusina Ni Juan (Stall 3)',
                'is_available' => true,
                'image_url' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop&q=60',
            ],
            [
                'category_id' => $silog->id,
                'name' => 'Bangsilog',
                'description' => 'Crispy fried marinated daing na bangus with egg and garlic rice.',
                'price' => 70.00,
                'stall_name' => 'Kusina Ni Juan (Stall 3)',
                'is_available' => true,
                'image_url' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop&q=60',
            ],
            [
                'category_id' => $silog->id,
                'name' => 'Hotsilog',
                'description' => 'Jumbo red hotdog with fried egg and garlic rice.',
                'price' => 50.00,
                'stall_name' => 'Kusina Ni Juan (Stall 3)',
                'is_available' => true,
                'image_url' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop&q=60',
            ],

            // Value Meals
            [
                'category_id' => $value->id,
                'name' => 'Crispy Fried Chicken w/ Gravy',
                'description' => 'Golden deep-fried chicken thigh served with hot steamed rice and rich brown gravy.',
                'price' => 60.00,
                'stall_name' => 'Kusina Ni Juan (Stall 3)',
                'is_available' => true,
                'image_url' => 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?w=500&auto=format&fit=crop&q=60',
            ],
            [
                'category_id' => $value->id,
                'name' => 'Pork Sisig Rice Bowl',
                'description' => 'Sizzling minced pork seasoned with onions, chili, and calamansi over steamed rice.',
                'price' => 65.00,
                'stall_name' => 'Kusina Ni Juan (Stall 3)',
                'is_available' => true,
                'image_url' => 'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=500&auto=format&fit=crop&q=60',
            ],
            [
                'category_id' => $value->id,
                'name' => 'Pork Adobo Meal',
                'description' => 'Tender pork chunks simmered in soy sauce, vinegar, garlic, and bay leaves.',
                'price' => 60.00,
                'stall_name' => 'Kusina Ni Juan (Stall 3)',
                'is_available' => true,
                'image_url' => 'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=500&auto=format&fit=crop&q=60',
            ],

            // Snacks & Merienda
            [
                'category_id' => $snacks->id,
                'name' => 'Pancit Canton Guisado',
                'description' => 'Stir-fried yellow noodles tossed with sliced vegetables and chicken strips.',
                'price' => 45.00,
                'stall_name' => 'Kusina Ni Juan (Stall 3)',
                'is_available' => true,
                'image_url' => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=500&auto=format&fit=crop&q=60',
            ],
            [
                'category_id' => $snacks->id,
                'name' => 'Cheesy French Fries (Large)',
                'description' => 'Crispy potato fries dusted with rich savory cheese powder.',
                'price' => 40.00,
                'stall_name' => 'Kusina Ni Juan (Stall 3)',
                'is_available' => true,
                'image_url' => 'https://images.unsplash.com/photo-1576107232684-1279f3908594?w=500&auto=format&fit=crop&q=60',
            ],
            [
                'category_id' => $snacks->id,
                'name' => 'Lumpiang Shanghai (4 pcs)',
                'description' => 'Crispy mini spring rolls stuffed with seasoned minced pork and sweet chili dip.',
                'price' => 35.00,
                'stall_name' => 'Kusina Ni Juan (Stall 3)',
                'is_available' => true,
                'image_url' => 'https://images.unsplash.com/photo-1541592106381-b31e9677c0e5?w=500&auto=format&fit=crop&q=60',
            ],

            // Beverages & Refreshers
            [
                'category_id' => $drinks->id,
                'name' => 'House Iced Tea (16oz)',
                'description' => 'Sweet refreshing lemon iced tea served ice-cold.',
                'price' => 25.00,
                'stall_name' => 'Kusina Ni Juan (Stall 3)',
                'is_available' => true,
                'image_url' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?w=500&auto=format&fit=crop&q=60',
            ],
            [
                'category_id' => $drinks->id,
                'name' => 'Calamansi Juice (16oz)',
                'description' => 'Freshly squeezed Philippine calamansi with honey syrup and crushed ice.',
                'price' => 25.00,
                'stall_name' => 'Kusina Ni Juan (Stall 3)',
                'is_available' => true,
                'image_url' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?w=500&auto=format&fit=crop&q=60',
            ],
            [
                'category_id' => $drinks->id,
                'name' => 'Iced Coffee Latte (16oz)',
                'description' => 'Chilled brewed coffee mixed with sweetened creamy milk.',
                'price' => 35.00,
                'stall_name' => 'Kusina Ni Juan (Stall 3)',
                'is_available' => true,
                'image_url' => 'https://images.unsplash.com/photo-1517256064527-09c73fc73e38?w=500&auto=format&fit=crop&q=60',
            ],
        ];

        foreach ($items as $item) {
            MenuItem::updateOrCreate(
                ['name' => $item['name'], 'category_id' => $item['category_id']],
                $item
            );
        }
    }
}
