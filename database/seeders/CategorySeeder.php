<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Silog Meals',
                'slug' => 'silog-meals',
                'description' => 'Hearty Filipino breakfast and rice bowls with egg.',
            ],
            [
                'name' => 'Value Meals',
                'slug' => 'value-meals',
                'description' => 'Budget-friendly meals with rice and viand for students.',
            ],
            [
                'name' => 'Snacks & Merienda',
                'slug' => 'snacks-merienda',
                'description' => 'Quick bites to enjoy between busy class schedules.',
            ],
            [
                'name' => 'Beverages & Refreshers',
                'slug' => 'beverages-refreshers',
                'description' => 'Cold drinks, juices, and coffees to quench your thirst.',
            ],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
