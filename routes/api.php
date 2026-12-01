<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CartItemController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminAccountController;

// Public API routes.
Route::get('/test', fn () => response()->json(['message' => 'API is working!']));
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::apiResource('categories', CategoryController::class)->only(['index','show']);


// All routes below require a Laravel Sanctum bearer token.
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::get('/dashboard/admin', [DashboardController::class, 'admin']);
    Route::get('/dashboard/customer', [DashboardController::class, 'customer']);
    Route::get('/admin/accounts', [AdminAccountController::class, 'index'])->middleware('role:admin');
    Route::patch('/admin/accounts/{user}', [AdminAccountController::class, 'update'])->middleware('role:admin');
    Route::delete('/admin/accounts/{user}', [AdminAccountController::class, 'destroy'])->middleware('role:admin');

    Route::apiResource('users', UserController::class)->only(['show','update','destroy']);
    Route::apiResource('categories', CategoryController::class)->only(['store','update','destroy'])->middleware('role:admin');
    Route::apiResource('products', ProductController::class)->only(['index','show']);
    Route::apiResource('products', ProductController::class)->only(['store','update','destroy'])->middleware('role:admin');

    Route::apiResource('shops', \App\Http\Controllers\ShopController::class)->parameters(['shops'=>'shop']);
    Route::apiResource('addresses', \App\Http\Controllers\AddressController::class)->parameters(['addresses'=>'address']);
    Route::apiResource('product-images', \App\Http\Controllers\ProductImageController::class)->parameters(['product-images'=>'productImage']);
    Route::apiResource('product-variants', \App\Http\Controllers\ProductVariantController::class)->only(['index','show'])->parameters(['product-variants'=>'productVariant']);
    Route::apiResource('product-variants', \App\Http\Controllers\ProductVariantController::class)->only(['store','update','destroy'])->parameters(['product-variants'=>'productVariant'])->middleware('role:admin');
    Route::apiResource('inventories', \App\Http\Controllers\InventoryController::class)->only(['index','show'])->parameters(['inventories'=>'inventory']);
    Route::apiResource('inventories', \App\Http\Controllers\InventoryController::class)->only(['store','update','destroy'])->parameters(['inventories'=>'inventory'])->middleware('role:admin');
    Route::apiResource('cart', CartController::class);
    Route::apiResource('cart-items', CartItemController::class)->parameters(['cart-items'=>'cartItem']);
    Route::apiResource('wishlists', \App\Http\Controllers\WishlistController::class)->parameters(['wishlists'=>'wishlist']);
    Route::apiResource('shop-followers', \App\Http\Controllers\ShopFollowerController::class)->parameters(['shop-followers'=>'shopFollower']);
    Route::apiResource('vouchers', \App\Http\Controllers\VoucherController::class)->parameters(['vouchers'=>'voucher']);
    Route::apiResource('shop-vouchers', \App\Http\Controllers\ShopVoucherController::class)->parameters(['shop-vouchers'=>'shopVoucher']);
    Route::apiResource('reviews', \App\Http\Controllers\ReviewController::class)->parameters(['reviews'=>'review']);
    Route::apiResource('returns', \App\Http\Controllers\ReturnRequestController::class)->parameters(['returns'=>'returnRequest']);
    Route::apiResource('shipments', \App\Http\Controllers\ShipmentController::class)->parameters(['shipments'=>'shipment']);
    Route::post('/checkout', [\App\Http\Controllers\CheckoutController::class, 'store']);
    Route::apiResource('orders', \App\Http\Controllers\OrderController::class)->only(['index','show','update']);
    Route::apiResource('shop-orders', \App\Http\Controllers\ShopOrderController::class)->only(['index','show'])->parameters(['shop-orders'=>'shopOrder'])->middleware('role:admin');
    Route::apiResource('order-items', \App\Http\Controllers\OrderItemController::class)->only(['index','show'])->parameters(['order-items'=>'orderItem'])->middleware('role:admin');
    Route::apiResource('payments', \App\Http\Controllers\PaymentController::class)->parameters(['payments'=>'payment'])->middleware('role:admin');
    Route::apiResource('order-addresses', \App\Http\Controllers\OrderAddressController::class)->parameters(['order-addresses'=>'orderAddress'])->middleware('role:admin');
    Route::apiResource('voucher-usages', \App\Http\Controllers\VoucherUsageController::class)->parameters(['voucher-usages'=>'voucherUsage'])->middleware('role:admin');
    Route::apiResource('shop-voucher-usages', \App\Http\Controllers\ShopVoucherUsageController::class)->parameters(['shop-voucher-usages'=>'shopVoucherUsage'])->middleware('role:admin');
});
