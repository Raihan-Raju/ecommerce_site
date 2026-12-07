<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::with('product')->where('user_id', Auth::id())->get();
        return view('shop.wishlist', compact('wishlists'));
    }

    public function add($id)
    {
        $product = Product::findOrFail($id);
        
        $exists = Wishlist::where('user_id', Auth::id())->where('product_id', $id)->exists();
        
        if (!$exists) {
            Wishlist::create([
                'user_id' => Auth::id(),
                'product_id' => $id
            ]);
            return back()->with('success', 'Product added to your wishlist!');
        }
        
        return back()->with('info', 'Product is already in your wishlist.');
    }

    public function remove($id)
    {
        $wishlist = Wishlist::where('user_id', Auth::id())->where('id', $id)->firstOrFail();
        $wishlist->delete();
        
        return back()->with('success', 'Product removed from wishlist!');
    }
}

