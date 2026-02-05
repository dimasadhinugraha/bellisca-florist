<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\ProductController as AdminProduct;
use App\Http\Controllers\Admin\MessageController as AdminMessage;

// Language Switcher
Route::get('/language/{locale}', function ($locale) {
    if (in_array($locale, ['id', 'en'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('switch.language');

// Public routes
// Temporary debug route to inspect Midtrans config (remove in production)
Route::get('/__debug-midtrans', function () {
    return response()->json(config('midtrans'));
});

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
Route::get('/cart', [ProductController::class, 'cart'])->name('cart');
Route::get('/checkout', [ProductController::class, 'checkout'])->name('checkout');

// Contact Form
Route::post('/contact', [MessageController::class, 'store'])->name('contact.store');

// Order Tracking (Public)
Route::get('/track/{order_id}', [PaymentController::class, 'trackOrder'])->name('track.order');

// Payment routes
Route::post('/payment/create', [PaymentController::class, 'createTransaction'])->name('payment.create');
Route::post('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');
Route::get('/payment/{token}', [PaymentController::class, 'paymentPage'])->name('payment.page');
Route::post('/payment/{token}/process', [PaymentController::class, 'processPayment'])->name('payment.process');
Route::post('/payment/confirm', [PaymentController::class, 'confirmPayment'])->name('payment.confirm');
Route::get('/track-order/{order_id}', [PaymentController::class, 'trackOrder'])->name('track.order');


// Admin Authentication routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Password Reset routes
    Route::get('password/reset', [\App\Http\Controllers\Admin\AdminForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('password/email', [\App\Http\Controllers\Admin\AdminForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('password/reset/{token}', [\App\Http\Controllers\Admin\AdminForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('password/reset', [\App\Http\Controllers\Admin\AdminForgotPasswordController::class, 'reset'])->name('password.update');

    // Admin protected routes
    Route::middleware('admin.auth')->group(function () {
        Route::get('dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
        Route::get('products', [AdminProduct::class, 'index'])->name('products');
        Route::get('products/{id}/edit', [AdminProduct::class, 'edit'])->name('products.edit');
        Route::post('products', [AdminProduct::class, 'store'])->name('products.store');
        Route::put('products/{id}', [AdminProduct::class, 'update'])->name('products.update');
        Route::delete('products/{id}', [AdminProduct::class, 'destroy'])->name('products.destroy');
        Route::post('products/delete-multiple', [AdminProduct::class, 'destroyMultiple'])->name('products.destroy.multiple');
        Route::get('orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders');
        Route::get('orders/export', [\App\Http\Controllers\Admin\OrderController::class, 'export'])->name('orders.export');
        Route::get('orders/{id}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
        Route::put('orders/{id}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.updateStatus');
        Route::post('orders/{id}/confirm', [\App\Http\Controllers\Admin\OrderController::class, 'confirmOrder'])->name('orders.confirm');
        Route::post('orders/{id}/resend-link', [\App\Http\Controllers\Admin\OrderController::class, 'resendPaymentLink'])->name('orders.resend');

        // Categories routes
        Route::post('categories', [\App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('categories.store');

        // Messages routes
        Route::get('messages', [AdminMessage::class, 'index'])->name('messages');
        Route::get('messages/{id}', [AdminMessage::class, 'show'])->name('messages.show');
        Route::delete('messages/{id}', [AdminMessage::class, 'destroy'])->name('messages.destroy');
        Route::post('messages/{id}/mark-read', [AdminMessage::class, 'markAsRead'])->name('messages.markAsRead');

        // Admin Management routes
        Route::get('admins', [\App\Http\Controllers\Admin\AdminManagementController::class, 'index'])->name('admins');
        Route::post('admins', [\App\Http\Controllers\Admin\AdminManagementController::class, 'store'])->name('admins.store');
        Route::delete('admins/{username}', [\App\Http\Controllers\Admin\AdminManagementController::class, 'destroy'])->name('admins.destroy');
    });
});
