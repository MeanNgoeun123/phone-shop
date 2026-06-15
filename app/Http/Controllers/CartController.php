<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        return view('cart');
    }
    
    public function add(Request $request)
    {
        // Handle adding to cart
        return response()->json(['success' => true]);
    }
    
    public function update($id, Request $request)
    {
        // Handle cart update
        return response()->json(['success' => true]);
    }
    
    public function remove($id)
    {
        // Handle cart removal
        return response()->json(['success' => true]);
    }
}