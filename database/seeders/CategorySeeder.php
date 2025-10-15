<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Fruits & Vegetables', 'photo' => '/images/categories/fruits_vegetables.jpg'],
            ['name' => 'Dairy Products', 'photo' => '/images/categories/dairy.jpg'],
            ['name' => 'Beverages', 'photo' => '/images/categories/beverages.jpg'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}

