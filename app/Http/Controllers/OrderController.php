<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    // Get cart quantities for Guest or Logged In Customer
    private function getCartQuantities()
    {
        if (Auth::check()) {
            return Cart::where('user_id', Auth::id())
                ->pluck('quantity', 'product_id')
                ->toArray();
        }

        return session()->get('cart', []);
    }

    // Get cart items with product details
    private function getCartItems()
    {
        $quantities = $this->getCartQuantities();

        if (empty($quantities)) {
            return collect();
        }

        $products = Product::with('category')
            ->whereIn('id', array_keys($quantities))
            ->get()
            ->keyBy('id');

        $cartItems = collect();

        foreach ($quantities as $productId => $quantity) {
            if (isset($products[$productId])) {
                $cartItems->push((object) [
                    'id' => $productId,
                    'product_id' => $productId,
                    'product' => $products[$productId],
                    'quantity' => (int) $quantity,
                ]);
            }
        }

        return $cartItems;
    }

    // Display Checkout
    public function checkout()
    {
        $cartItems = $this->getCartItems();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $customer = Auth::user();

        return view('checkout.index', compact('cartItems', 'customer'));
    }

    // Place Order
    public function placeOrder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
        ]);

        $quantities = $this->getCartQuantities();

        if (empty($quantities)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        try {
            $order = DB::transaction(function () use ($request, $quantities) {

                $totalPrice = 0;
                $orderProducts = [];

                // Lock products and verify available stock
                foreach ($quantities as $productId => $quantity) {

                    $product = Product::where('id', $productId)
                        ->lockForUpdate()
                        ->first();

                    if (!$product) {
                        throw new \RuntimeException(
                            'A product in your cart is no longer available.'
                        );
                    }

                    $quantity = (int) $quantity;

                    if ($quantity < 1 || $quantity > $product->stock) {
                        throw new \RuntimeException(
                            $product->name . ' has insufficient stock. Available stock: ' . $product->stock
                        );
                    }

                    // Apply discount price when valid
                    $price = (
                        $product->discount_price &&
                        $product->discount_price > 0 &&
                        $product->discount_price < $product->price
                    ) ? $product->discount_price : $product->price;

                    $subtotal = $price * $quantity;
                    $totalPrice += $subtotal;

                    $orderProducts[] = [
                        'product' => $product,
                        'quantity' => $quantity,
                        'price' => $price,
                    ];
                }

                // Create Order
                $order = Order::create([
                    'user_id' => Auth::id(),
                    'customer_name' => $request->name,
                    'customer_email' => $request->email,
                    'total_amount' => $totalPrice,
                    'total_price' => $totalPrice,
                    'status' => 'pending',
                    'payment_status' => 'unpaid',
                    'address' => $request->address,
                    'shipping_address' => $request->address,
                    'phone' => $request->phone,
                ]);

                // Create Order Items and reduce stock
                foreach ($orderProducts as $item) {

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product']->id,
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                    ]);

                    $item['product']->decrement(
                        'stock',
                        $item['quantity']
                    );
                }

                return $order;
            });

            // Clear cart after successful order
            if (Auth::check()) {
                Cart::where('user_id', Auth::id())->delete();
            } else {
                session()->forget('cart');
            }

            // Registered Customer
            if (Auth::check()) {
                return redirect()->route('orders.index')
                    ->with('success', 'Order placed successfully! Order ID: #' . $order->id);
            }

            // Guest Customer
            return redirect()->route('orders.track')
                ->with('success', 'Order placed successfully! Your Order ID is #' . $order->id . '. Please use your Order ID and Mobile Number to track your order.');

        } catch (\Throwable $e) {

            Log::error('Order placement failed', [
                'message' => $e->getMessage(),
                'user_id' => Auth::id(),
            ]);

            return redirect()->route('checkout')
                ->withInput()
                ->with('error', $e instanceof \RuntimeException
                    ? $e->getMessage()
                    : 'Unable to place your order. Please try again.');
        }
    }

    // Display Order Tracking Form
    public function showTrackingForm()
    {
        return view('orders.track', [
            'order' => null,
        ]);
    }

    // Track Order using Order ID and Mobile Number
    public function trackOrder(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer|min:1',
            'phone' => 'required|string|max:20',
        ]);

        $order = Order::with('items.product')
            ->where('id', $request->order_id)
            ->where('phone', $request->phone)
            ->first();

        if (!$order) {
            return redirect()
                ->route('orders.track')
                ->withInput()
                ->with('error', 'No order found. Please check your Order ID and Mobile Number.');
        }

        return view('orders.track', compact('order'));
    }

    // Registered Customer Order History
    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items.product')
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }
}
