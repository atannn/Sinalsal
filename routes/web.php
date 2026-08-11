<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProductVariantController as AdminProductVariantController;
use App\Http\Controllers\Admin\ProductImageController as AdminProductImageController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\ConsultantController;
use App\Http\Controllers\Customer\StoreController;
use App\Http\Controllers\Customer\CartController as CustomerCartController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\AddressController as CustomerAddressController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', [StoreController::class, 'home'])->name('storefront');
Route::get('/products', [StoreController::class, 'products'])->name('customer.products.index');
Route::get('/hubungi-konsultan', [ConsultantController::class, 'index'])->name('customer.consultant');

// Customer pages
Route::get('/cart', function () {
    return view('customer.cart');
})->name('customer.cart');

Route::get('/invoice', function () {
    return view('customer.invoice');
})->name('customer.invoice');

Route::get('/product/{id}', [StoreController::class, 'detail'])->name('customer.product.show');

Route::prefix('admin')->middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    // Admin profile page
    Route::get('/profile', function () {
        return view('admin.profile');
    })->name('admin.profile');

    Route::resource('categories', AdminCategoryController::class)->names('admin.categories');
    Route::resource('products', AdminProductController::class)->names('admin.products');

    // Nested: variants & images
    Route::post('products/{product}/variants', [AdminProductVariantController::class, 'store'])->name('admin.products.variants.store');
    Route::put('products/{product}/variants/{variant}', [AdminProductVariantController::class, 'update'])->name('admin.products.variants.update');
    Route::delete('products/{product}/variants/{variant}', [AdminProductVariantController::class, 'destroy'])->name('admin.products.variants.destroy');

    Route::post('products/{product}/images', [AdminProductImageController::class, 'store'])->name('admin.products.images.store');
    Route::delete('products/{product}/images/{image}', [AdminProductImageController::class, 'destroy'])->name('admin.products.images.destroy');
    Route::post('products/{product}/images/{image}/primary', [AdminProductImageController::class, 'setPrimary'])->name('admin.products.images.primary');
    Route::get('products/{product}/images', function (Product $product) {
        return redirect()->route('admin.products.edit', $product);
    })->name('admin.products.images.index');

    Route::resource('orders', AdminOrderController::class)->only(['index', 'show', 'update'])->names('admin.orders');
    Route::resource('users', AdminUserController::class)->only(['index', 'show', 'update'])->names('admin.users');
    Route::get('/settings', [AdminSettingsController::class, 'index'])->name('admin.settings.index');
    Route::patch('/settings', [AdminSettingsController::class, 'update'])->name('admin.settings.update');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Customer checkout (Midtrans Snap)
    Route::post('/checkout/snap-token', [CheckoutController::class, 'createSnapToken'])->name('checkout.snap');
    Route::post('/checkout/finalize', [CheckoutController::class, 'finalize'])->name('checkout.finalize');
    Route::post('/checkout/orders/{order}/retry-snap', [CheckoutController::class, 'retrySnap'])->name('checkout.retry');

    // Customer cart
    Route::get('/cart/items', [CustomerCartController::class, 'items'])->name('customer.cart.items');
    Route::post('/cart/sync', [CustomerCartController::class, 'sync'])->name('customer.cart.sync');
    Route::post('/cart/add', [CustomerCartController::class, 'add'])->name('customer.cart.add');
    Route::patch('/cart/item/{variant}', [CustomerCartController::class, 'update'])->name('customer.cart.update');
    Route::delete('/cart/item/{variant}', [CustomerCartController::class, 'remove'])->name('customer.cart.remove');
    Route::delete('/cart/clear', [CustomerCartController::class, 'clear'])->name('customer.cart.clear');

    // Customer orders
    Route::get('/orders', [CustomerOrderController::class, 'index'])->name('customer.orders.index');
    Route::get('/orders/history', function () {
        return redirect()->route('customer.orders.index', ['status' => 'history']);
    })->name('customer.orders.history');
    Route::get('/orders/{order}', [CustomerOrderController::class, 'show'])->name('customer.orders.show');

    // Customer addresses
    Route::post('/profile/addresses', [CustomerAddressController::class, 'store'])->name('customer.addresses.store');
    Route::post('/profile/addresses/{address}/primary', [CustomerAddressController::class, 'makePrimary'])->name('customer.addresses.primary');
    Route::delete('/profile/addresses/{address}', [CustomerAddressController::class, 'destroy'])->name('customer.addresses.destroy');

    // Customer consultant
    Route::post('/hubungi-konsultan', [ConsultantController::class, 'store'])->name('customer.consultant.store');
    Route::get('/hubungi-konsultan/{consultation}', [ConsultantController::class, 'show'])->name('customer.consultant.show');
    Route::delete('/hubungi-konsultan/{consultation}', [ConsultantController::class, 'destroy'])->name('customer.consultant.destroy');
});

require __DIR__ . '/auth.php';
