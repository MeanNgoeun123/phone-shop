<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('is_featured', true)
            ->where('is_active', true)
            ->limit(8)
            ->get();
            
        $newProducts = Product::where('is_active', true)
            ->latest()
            ->limit(8)
            ->get();
            
        $categories = Category::where('is_active', true)->limit(6)->get();
        $brands = Brand::where('is_active', true)->limit(8)->get();
        
        return view('home', compact('featuredProducts', 'newProducts', 'categories', 'brands'));
    }
}