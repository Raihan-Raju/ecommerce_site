<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\WishlistController;

// Language Switcher
Route::get('/lang/{locale}', [LanguageController::class, 'switchLang'])
    ->name('lang.switch');

// Public Routes
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/shop', [ProductController::class, 'shop'])->name('shop');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');
Route::view('/help', 'help')->name('help');

// Auth Routes (Guest)
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Forgot Password
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
        ->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])
        ->name('password.reset');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->name('password.update');

});

// Forced Password Change Routes
Route::middleware('auth')->group(function () {

    Route::get('/change-password', [AuthController::class, 'showPasswordChange'])
        ->name('password.change');

    Route::post('/change-password', [AuthController::class, 'updatePassword'])
        ->name('password.change.update');

});

// Logout Route
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Cart Routes (Guest + Logged In Users)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::put('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');

// Checkout Routes (Guest + Logged In Users)
Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
Route::post('/order/place', [OrderController::class, 'placeOrder'])->name('order.place');

// Guest + Registered Order Tracking
Route::get('/track-order', [OrderController::class, 'showTrackingForm'])
    ->name('orders.track');

Route::post('/track-order', [OrderController::class, 'trackOrder'])
    ->name('orders.track.submit');

// User Protected Routes
Route::middleware(['user'])->group(function () {

    // Customer Orders
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('orders.index');

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/add/{id}', [WishlistController::class, 'add'])->name('wishlist.add');
    Route::delete('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');

});


// Admin Protected Routes
Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () 
{

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->middleware('permission:dashboard.view')
        ->name('dashboard');

    // User Management
    Route::get('/users', [UserManagementController::class, 'index'])
        ->middleware('permission:users.view')
        ->name('users');

    Route::get('/users/{id}/edit', [UserManagementController::class, 'edit'])
    ->middleware('permission:users.edit')
    ->name('users.edit');

    Route::put('/users/{id}', [UserManagementController::class, 'update'])
    ->middleware('permission:users.edit')
    ->name('users.update');
    
    Route::delete('/users/{id}', [UserManagementController::class, 'destroy'])
    ->middleware('permission:users.delete')
    ->name('users.destroy');

    Route::post('/users', [UserManagementController::class, 'store'])
        ->middleware('permission:users.create')
        ->name('users.store');
    
    // Categories
    Route::get('/categories', [AdminController::class, 'manageCategories'])
        ->middleware('permission:categories.view')
        ->name('categories');

    Route::post('/categories', [AdminController::class, 'storeCategory'])
        ->middleware('permission:categories.manage')
        ->name('categories.store');

    Route::delete('/categories/{id}', [AdminController::class, 'deleteCategory'])
        ->middleware('permission:categories.manage')
        ->name('categories.destroy');

    // Products
    Route::get('/products', [AdminController::class, 'manageProducts'])
        ->middleware('permission:products.view')
        ->name('products');

    Route::post('/products', [AdminController::class, 'storeProduct'])
        ->middleware('permission:products.create')
        ->name('products.store');

    Route::put('/products/{id}', [AdminController::class, 'updateProduct'])
        ->middleware('permission:products.edit')
        ->name('products.update');

    Route::delete('/products/{id}', [AdminController::class, 'deleteProduct'])
        ->middleware('permission:products.delete')
        ->name('products.destroy');

    // Orders
    Route::get('/orders', [AdminController::class, 'viewOrders'])
        ->middleware('permission:orders.view')
        ->name('orders');

    Route::put('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])
        ->middleware('permission:orders.process')
        ->name('orders.status');

});

