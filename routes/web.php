<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Owner\OwnerDashboardController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PublicHomeController;
use App\Http\Controllers\PublicShopController;

// Public Routes
Route::get('/', [PublicHomeController::class, 'index'])->name('home');
Route::get('/shop', [PublicShopController::class, 'index'])->name('shop');
Route::get('/product/{slug}', [PublicShopController::class, 'show'])->name('product.show');
Route::get('/categories', [PublicShopController::class, 'categories'])->name('categories');
Route::get('/about', function() { return view('about'); })->name('about');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// Checkout Routes (Requires Auth)
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
});

// Universal Dashboard (Redirects based on role)
Route::get('/dashboard', function () {
    $role = auth()->user()->role;
    if ($role === 'Owner') return redirect()->route('owner.dashboard');
    if ($role === 'Admin') return redirect()->route('admin.dashboard');
    
    $orders = \App\Models\Order::where('user_id', auth()->id())->latest()->get();
    return view('dashboard', compact('orders')); // Customer dashboard
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin Routes
Route::middleware(['auth', 'role:Admin,Owner'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/products', [AdminDashboardController::class, 'products'])->name('admin.products');
    Route::post('/products', [AdminDashboardController::class, 'storeProduct'])->name('admin.products.store');
    Route::get('/orders', [AdminDashboardController::class, 'orders'])->name('admin.orders');
    Route::get('/categories', [AdminDashboardController::class, 'categories'])->name('admin.categories');
    Route::get('/inventory', [AdminDashboardController::class, 'inventory'])->name('admin.inventory');
});

// Owner Only Routes
Route::middleware(['auth', 'role:Owner'])->prefix('owner')->group(function () {
    Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('owner.dashboard');
    Route::get('/users', [OwnerDashboardController::class, 'users'])->name('owner.users');
    Route::get('/analytics', [OwnerDashboardController::class, 'analytics'])->name('owner.analytics');
    Route::get('/settings', [OwnerDashboardController::class, 'settings'])->name('owner.settings');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
