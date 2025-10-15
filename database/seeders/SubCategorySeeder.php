<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\SubCategory;

class SubCategorySeeder extends Seeder
{
    public function run()
    {
        $subCategories = [
            // For Fruits & Vegetables
            ['category_name' => 'Fruits & Vegetables', 'name' => 'Fresh Fruits', 'photo' => '/images/subcategories/fresh_fruits.jpg'],
            ['category_name' => 'Fruits & Vegetables', 'name' => 'Leafy Greens', 'photo' => '/images/subcategories/leafy_greens.jpg'],

            // For Dairy Products
            ['category_name' => 'Dairy Products', 'name' => 'Milk', 'photo' => '/images/subcategories/milk.jpg'],
            ['category_name' => 'Dairy Products', 'name' => 'Cheese', 'photo' => '/images/subcategories/cheese.jpg'],

            // For Beverages
            ['category_name' => 'Beverages', 'name' => 'Soft Drinks', 'photo' => '/images/subcategories/soft_drinks.jpg'],
            ['category_name' => 'Beverages', 'name' => 'Juices', 'photo' => '/images/subcategories/juice.jpg'],
        ];

        foreach ($subCategories as $subCat) {
            $category = Category::where('name', $subCat['category_name'])->first();
            if ($category) {
                SubCategory::create([
                    'category_id' => $category->id,
                    'name' => $subCat['name'],
                    'photo' => $subCat['photo'],
                ]);
            }
        }
    }
}

