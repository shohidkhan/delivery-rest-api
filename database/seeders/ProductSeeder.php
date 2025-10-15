<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SubCategory;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            // Fresh Fruits
            ['sub_category_name' => 'Fresh Fruits', 'name' => 'Apple', 'photo' => '/images/products/apple.jpg', 'price' => 150, 'size' => 1, 'measurement_unit' => 'kg', 'description' => 'Fresh Red Apples.'],

            ['sub_category_name' => 'Fresh Fruits', 'name' => 'Banana', 'photo' => '/images/products/banana.jpg', 'price' => 60, 'size' => 12, 'measurement_unit' => 'pc', 'description' => 'Sweet Bananas.'],

            // Leafy Greens
            ['sub_category_name' => 'Leafy Greens', 'name' => 'Spinach', 'photo' => '/images/products/spinach.jpg', 'price' => 50, 'size' => '500', 'measurement_unit' => 'g', 'description' => 'Organic Spinach.'],

            // Milk
            ['sub_category_name' => 'Milk', 'name' => 'Full Cream Milk', 'photo' => '/images/products/full_cream_milk.jpg', 'price' => 80, 'size' => 2, 'measurement_unit' => 'litre', 'description' => 'Pure Cow Milk.'],

            // Soft Drinks
            ['sub_category_name' => 'Soft Drinks', 'name' => 'Coca-Cola', 'photo' => '/images/products/coca_cola.jpg', 'price' => 30, 'size' => 500, 'measurement_unit' => 'ml', 'description' => 'Chilled Coke.'],
        ];

        foreach ($products as $product) {
            $subCategory = SubCategory::where('name', $product['sub_category_name'])->first();
            if ($subCategory) {
                Product::create([
                    'sub_category_id' => $subCategory->id,
                    'name' => $product['name'],
                    'photo' => $product['photo'],
                    'price' => $product['price'],
                    'size' => $product['size'],
                    'measurement_unit' => $product['measurement_unit'],
                    'description' => $product['description'],
                ]);
            }
        }
    }
}

