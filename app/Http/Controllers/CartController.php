<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index() {
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        return view('cart.index', compact('cartItems'));
    }

    public function add(Request $request) {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = Cart::where('user_id', Auth::id())
                    ->where('product_id', $request->product_id)
                    ->first();

        if ($cart) {
            $cart->quantity += $request->quantity;
            $cart->save();
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'quantity' => $request->quantity
            ]);
        }

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function update(Request $request, $id) {
        $request->validate(['quantity' => 'required|integer|min:1']);
        $cart = Cart::where('user_id', Auth::id())->findOrFail($id);
        $cart->quantity = $request->quantity;
        $cart->save();
        
        return redirect()->back()->with('success', 'Cart updated!');
    }

    public function remove($id) {
        $cart = Cart::where('user_id', Auth::id())->findOrFail($id);
        $cart->delete();
        
        return redirect()->back()->with('success', 'Item removed from cart!');
    }
}
