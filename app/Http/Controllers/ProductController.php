<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{   
    private function sanitizeDescription($html)
    {
        $config = \HTMLPurifier_Config::createDefault();

        $config->set('HTML.Allowed', 'p,br,strong,b,em,i,u,s,h1,h2,h3,h4,ul,ol,li,a[href|target|rel],blockquote,span[style],div[style]');

        $config->set('CSS.AllowedProperties', [
            'text-align',
            'color',
            'background-color',
            'font-weight',
            'font-style',
            'text-decoration'
        ]);

        $config->set('HTML.TargetBlank', true);

        $purifier = new \HTMLPurifier($config);

        return $purifier->purify($html ?? '');
    }
    
    public function index() {
        $products = Product::where('status', true)->latest()->paginate(8);
        $discountedProducts = Product::where('status', true)->whereNotNull('discount_price')->latest()->take(5)->get();
        $categories = Category::all();
        return view('home', compact('products', 'discountedProducts', 'categories'));
    }

    public function shop(Request $request) {
        $query = Product::where('status', true);
        
        if ($request->has('category') && $request->category != '') {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }
        
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        if ($request->has('sort')) {
            if ($request->sort == 'price_asc') {
                $query->orderBy('price', 'asc');
            } elseif ($request->sort == 'price_desc') {
                $query->orderBy('price', 'desc');
            } else {
                $query->latest();
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate(6);
        $categories = Category::all();
        
        return view('shop.index', compact('products', 'categories'));
    }

    public function show($slug) {
        
        $product = Product::where('slug', $slug)->where('status', true)->firstOrFail();
        $safeDescription = $this->sanitizeDescription($product->description);

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', true)
            ->take(4)
            ->get();

        return view('shop.show', compact('product', 'relatedProducts', 'safeDescription'));
    }
}
