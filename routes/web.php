<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DesignerController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminOrderController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/kategori/{category:slug}', [ProductController::class, 'category'])->name('products.category');

// Designer Routes
Route::get('/designer', [DesignerController::class, 'index'])->name('designer.index');
Route::get('/designer/{variant}', [DesignerController::class, 'create'])->name('designer.create');
Route::post('/designer/save', [DesignerController::class, 'save'])->name('designer.save');
Route::post('/designer/pricing', [DesignerController::class, 'calculatePricing'])->name('designer.pricing');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/apply-coupon', [CartController::class, 'applyCoupon'])->name('cart.apply-coupon');

// Checkout Routes
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
});

// Profile Routes
Route::middleware('auth')->prefix('profil')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('index');
    Route::get('/pesanan', [ProfileController::class, 'orders'])->name('orders');
    Route::get('/pesanan/{order}', [ProfileController::class, 'orderDetail'])->name('orders.show');
    Route::get('/desain', [ProfileController::class, 'designs'])->name('designs');
    Route::get('/alamat', [ProfileController::class, 'addresses'])->name('addresses');
    Route::post('/alamat', [ProfileController::class, 'storeAddress'])->name('addresses.store');
    Route::patch('/alamat/{address}', [ProfileController::class, 'updateAddress'])->name('addresses.update');
    Route::delete('/alamat/{address}', [ProfileController::class, 'deleteAddress'])->name('addresses.delete');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Products Management
    Route::resource('products', AdminProductController::class);
    Route::post('products/{product}/variants', [AdminProductController::class, 'storeVariant'])->name('products.variants.store');
    Route::patch('products/{product}/variants/{variant}', [AdminProductController::class, 'updateVariant'])->name('products.variants.update');
    Route::delete('products/{product}/variants/{variant}', [AdminProductController::class, 'deleteVariant'])->name('products.variants.delete');
    
    // Orders Management
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
});

// Webhook Routes
Route::post('/webhooks/midtrans', [CheckoutController::class, 'midtransWebhook'])->name('webhooks.midtrans');

// Static Pages
Route::get('/bantuan', function () {
    return view('pages.help');
})->name('help');

Route::get('/tentang', function () {
    return view('pages.about');
})->name('about');

Route::get('/kontak', function () {
    return view('pages.contact');
})->name('contact');

require __DIR__.'/auth.php';
