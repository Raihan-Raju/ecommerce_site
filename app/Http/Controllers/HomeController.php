<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Load featured products and limit to 8
        $featuredProducts = Product::where('featured', true)
                                   ->with('category')
                                   ->latest()
                                   ->take(8)
                                   ->get();
        
        // Load some top categories to showcase on homepage (max 4)
        $categories = Category::latest()->take(4)->get();
        
        return view('home', compact('featuredProducts', 'categories'));
    }
}
