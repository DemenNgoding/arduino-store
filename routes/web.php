<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;

Route::get('/', [ShopController::class, 'index'])->name('home');
Route::get('/products', [ShopController::class, 'products'])->name('products.index');
Route::get('/products/{slug}', [ShopController::class, 'show'])->name('products.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/payment/{external_id}', [CheckoutController::class, 'payment'])->name('checkout.payment');
Route::post('/checkout/simulate/{external_id}', [CheckoutController::class, 'simulate'])->name('checkout.simulate');

Route::post('/webhook/xendit/va', function (\Illuminate\Http\Request $request) {
    $data = $request->all();
    if (isset($data['external_id']) && isset($data['amount'])) {
        $order = \App\Models\Order::where('external_id', $data['external_id'])->first();
        if ($order) {
            $order->update([
                'payment_status' => 'PAID',
            ]);
        }
    }
    return response()->json(['status' => 'success']);
});

Route::post('/webhook/xendit/qris', function (\Illuminate\Http\Request $request) {
    $data = $request->all();
    // Payload QRIS Xendit biasanya menggunakan qr_code_external_id
    $ext_id = $data['qr_code_external_id'] ?? $data['external_id'] ?? null;
    
    if ($ext_id && isset($data['amount'])) {
        $order = \App\Models\Order::where('external_id', $ext_id)->first();
        if ($order) {
            $order->update([
                'payment_status' => 'PAID',
            ]);
        }
    }
    return response()->json(['status' => 'success']);
});

