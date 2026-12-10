<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use HTMLPurifier;
use HTMLPurifier_Config;

class AdminController extends Controller
{  
    private function sanitizeDescription($html)
    {
        $config = HTMLPurifier_Config::createDefault();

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
        $config->set('URI.SafeIframeRegexp', null);

        $purifier = new \HTMLPurifier($config);

        return $purifier->purify($html);
    }

    public function dashboard() {
        $totalOrders = Order::count();
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalOrders', 'totalUsers', 'totalProducts', 'recentOrders'));
    }

    // Categories
    public function manageCategories() {
        $categories = Category::all();
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request) {
        $request->validate(['name' => 'required|string|max:255']);
        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);
        return redirect()->back()->with('success', 'Category added.');
    }

    public function deleteCategory($id) {
        Category::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Category deleted.');
    }

    // Products
    public function manageProducts() {
        $products = Product::with('category')->get();
        $categories = Category::all();
        return view('admin.products', compact('products', 'categories'));
    }

    public function storeProduct(Request $request) 
    {
       $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'discount_price' => 'nullable|numeric|lt:price',
            'stock' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gallery_images' => 'nullable|array|max:8',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'youtube_url' => 'nullable|url|max:500'
        ]); 

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('uploads/products', 'public');
        }

        $galleryImages = [];

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $galleryImage) {
                $galleryImages[] = $galleryImage->store('uploads/products/gallery', 'public');
            }
        }

        Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'sku' => 'SKU-' . strtoupper(Str::random(10)),
            'category_id' => $request->category_id,
            'description' => $this->sanitizeDescription($request->description),
            'price' => $request->price,
            'discount_price' => $request->discount_price,
            'image' => $imagePath,
            'gallery_images' => $galleryImages,
            'youtube_url' => $request->youtube_url,
            'stock' => $request->stock,
            'status' => true
        ]);

        return redirect()->back()->with('success', 'Product added.');
    }

    public function updateProduct(Request $request, $id) {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'discount_price' => 'nullable|numeric|lt:price',
            'stock' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gallery_images' => 'nullable|array|max:8',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'youtube_url' => 'nullable|url|max:500'
        ]);

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $product->image = $request->file('image')->store('uploads/products', 'public');
        }

        if ($request->hasFile('gallery_images')) 
        {
            $galleryImages = $product->gallery_images ?? [];

            foreach ($request->file('gallery_images') as $galleryImage) {
                $galleryImages[] = $galleryImage->store('uploads/products/gallery', 'public');
            }

            $product->gallery_images = $galleryImages;
        }

        $product->youtube_url = $request->youtube_url;

        $product->name = $request->name;
        $product->slug = Str::slug($request->name);
        $product->category_id = $request->category_id;
        $product->description = $this->sanitizeDescription($request->description);
        $product->price = $request->price;
        $product->discount_price = $request->discount_price;
        $product->stock = $request->stock;
        
        $product->save();

        return redirect()->back()->with('success', 'Product updated successfully.');
    }

    public function deleteProduct($id) 
    {
        $product = Product::findOrFail($id);

        // Delete Main Image
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        // Delete Gallery Images
        if (!empty($product->gallery_images)) {
            foreach ($product->gallery_images as $galleryImage) {
                if (Storage::disk('public')->exists($galleryImage)) {
                    Storage::disk('public')->delete($galleryImage);
                }
            }
        }

        $product->delete();

        return redirect()->back()->with('success', 'Product deleted.');
    }

    // Orders
    // public function viewOrders() {
    //     $orders = Order::with('user')->latest()->get();
    //     return view('admin.orders', compact('orders'));
    // }

    public function viewOrders() {
        $orders = Order::with(['user', 'items.product'])->latest()->get();
        return view('admin.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, $id) {
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();
        return redirect()->back()->with('success', 'Order status updated.');
    }
}
