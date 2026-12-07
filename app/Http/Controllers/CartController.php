<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Display Cart
    public function index()
    {
        if (Auth::check()) {
            $cartItems = Cart::where('user_id', Auth::id())
                ->with('product.category')
                ->get();
        } else {
            $sessionCart = session()->get('cart', []);

            $products = Product::with('category')
                ->whereIn('id', array_keys($sessionCart))
                ->get()
                ->keyBy('id');

            $cartItems = collect();

            foreach ($sessionCart as $productId => $quantity) {
                if (isset($products[$productId])) {
                    $cartItems->push((object) [
                        'id' => $productId,
                        'product' => $products[$productId],
                        'quantity' => $quantity,
                    ]);
                }
            }
        }

        return view('cart.index', compact('cartItems'));
    }

    // Add Product to Cart
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $quantity = (int) $request->quantity;

        if ($product->stock < 1) {
            return back()->with('error', 'This product is out of stock.');
        }

        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->first();

            $newQuantity = ($cart ? $cart->quantity : 0) + $quantity;

            if ($newQuantity > $product->stock) {
                return back()->with('error', 'Not enough stock available.');
            }

            if ($cart) {
                $cart->quantity = $newQuantity;
                $cart->save();
            } else {
                Cart::create([
                    'user_id' => Auth::id(),
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                ]);
            }
        } else {
            $sessionCart = session()->get('cart', []);

            $newQuantity = ($sessionCart[$product->id] ?? 0) + $quantity;

            if ($newQuantity > $product->stock) {
                return back()->with('error', 'Not enough stock available.');
            }

            $sessionCart[$product->id] = $newQuantity;

            session()->put('cart', $sessionCart);
        }

        return back()->with('success', 'Product added to cart!');
    }

    // Update Cart Quantity
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $quantity = (int) $request->quantity;

        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::id())->findOrFail($id);
            $product = Product::findOrFail($cart->product_id);

            if ($quantity > $product->stock) {
                return back()->with('error', 'Not enough stock available.');
            }

            $cart->quantity = $quantity;
            $cart->save();
        } else {
            $sessionCart = session()->get('cart', []);

            if (!isset($sessionCart[$id])) {
                abort(404);
            }

            $product = Product::findOrFail($id);

            if ($quantity > $product->stock) {
                return back()->with('error', 'Not enough stock available.');
            }

            $sessionCart[$id] = $quantity;
            session()->put('cart', $sessionCart);
        }

        return back()->with('success', 'Cart updated!');
    }

    // Remove Product from Cart
    public function remove($id)
    {
        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::id())->findOrFail($id);
            $cart->delete();
        } else {
            $sessionCart = session()->get('cart', []);

            if (!isset($sessionCart[$id])) {
                abort(404);
            }

            unset($sessionCart[$id]);
            session()->put('cart', $sessionCart);
        }

        return back()->with('success', 'Item removed from cart!');
    }
}