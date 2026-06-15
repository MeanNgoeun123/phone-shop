<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create categories
        $categories = [
            ['name' => 'Smartphones', 'slug' => 'smartphones'],
            ['name' => 'Flagship', 'slug' => 'flagship'],
            ['name' => 'Mid-Range', 'slug' => 'mid-range'],
            ['name' => 'Budget', 'slug' => 'budget'],
        ];
        
        foreach ($categories as $category) {
            Category::create($category);
        }
        
        // Create brands
        $brands = ['Apple', 'Samsung', 'Google', 'OnePlus', 'Xiaomi'];
        foreach ($brands as $brand) {
            Brand::create(['name' => $brand, 'slug' => strtolower($brand)]);
        }
        
        // Create sample products
        $products = [
            [
                'name' => 'iPhone 15 Pro',
                'slug' => 'iphone-15-pro',
                'description' => 'The latest iPhone with A17 Pro chip',
                'price' => 999.99,
                'sku' => 'IP15P001',
                'category_id' => 1,
                'brand_id' => 1,
                'is_featured' => true,
            ],
            [
                'name' => 'Samsung Galaxy S24',
                'slug' => 'samsung-galaxy-s24',
                'description' => 'Experience the power of Galaxy AI',
                'price' => 899.99,
                'sku' => 'SGS24001',
                'category_id' => 1,
                'brand_id' => 2,
                'is_featured' => true,
            ],
        ];
        
        foreach ($products as $product) {
            Product::create($product);
        }
    }
}