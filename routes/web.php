<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

// ==== Public controllers (site) ====
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LoyaltyPointController;
use App\Http\Controllers\WishlistController;

// ==== Admin controllers ====
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController as AdminProductController;
use App\Http\Controllers\CategoryController as AdminCategoryController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminPaymentController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\ReportController as AdminReport;
use App\Http\Controllers\Admin\TicketAdminController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\StatisticsController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;

// ==== VNPAY controller ====
use App\Http\Controllers\Payment\VnpayController;

// Home
Route::view('/', 'welcome')->name('home');
Route::view('/home', 'welcome')->name('home.redirect');

// Guest (USER)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/auth/{provider}', [AuthController::class, 'redirectToProvider'])->name('social.redirect');
    Route::get('/auth/{provider}/callback', [AuthController::class, 'handleProviderCallback'])->name('social.callback');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Email Verification
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', fn() => view('auth.verify-email'))->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect()->route('home')->with('success', 'Xác thực email thành công.');
    })->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('status', 'verification-link-sent');
    })->middleware('throttle:6,1')->name('verification.send');
});

// Profile
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
});

// Products
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');
Route::get('/products/{product}', [ProductController::class, 'show'])->middleware('log.view')->name('products.show');

// Cart
Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/update/{product}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/apply-coupon', [CartController::class, 'applyCoupon'])->name('cart.applyCoupon');
});

// Reviews (User)
Route::middleware('auth')->group(function () {
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/reviews/{review}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

// Loyalty
Route::middleware('auth')->get('/loyalty', [LoyaltyPointController::class, 'index'])->name('loyalty.index');

// Tickets
Route::middleware('auth')->group(function () {
    Route::resource('tickets', TicketController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('/tickets/{ticket}/reply', [TicketController::class, 'reply'])->name('tickets.reply');
});

// Orders and Payments
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('orders', OrderController::class);
    Route::get('/orders/{order}/payment', [PaymentController::class, 'showPaymentForm'])->name('payment.show');
    Route::post('/orders/{order}/payment/cod', [PaymentController::class, 'processCodPayment'])->name('payment.cod');
    Route::post('/orders/{order}/payment/momo', [PaymentController::class, 'processMoMoPayment'])->name('payment.momo');
    Route::post('/orders/{order}/payment/vnpay', [VnpayController::class, 'create'])->name('vnpay.create');
    Route::get('/orders/{order}/payment/success', [PaymentController::class, 'success'])->name('payment.success');
});

// VNPAY
Route::get('/payment/vnpay/return', [VnpayController::class, 'return'])->name('vnpay.return');
Route::match(['GET', 'POST'], '/payment/vnpay/ipn', [VnpayController::class, 'ipn'])->name('vnpay.ipn');
Route::get('/payment/return', [PaymentController::class, 'paymentReturn'])->name('payment.return');
Route::post('/payment/notify', [PaymentController::class, 'paymentNotify'])->name('payment.notify');

// Admin Area
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::resource('products', AdminProductController::class);
        Route::resource('categories', AdminCategoryController::class);
        Route::resource('users', AdminUserController::class);
        Route::resource('orders', AdminOrderController::class);
        Route::resource('payments', AdminPaymentController::class);
        Route::resource('coupons', AdminCouponController::class);

        Route::post('/payments/{payment}/confirm-cod', [AdminPaymentController::class, 'confirmCodPayment'])->name('payments.confirm-cod');
        Route::post('/payments/{payment}/confirm-momo', [AdminPaymentController::class, 'confirmMoMoPayment'])->name('payments.confirm-momo');
        Route::post('/payments/{payment}/reject', [AdminPaymentController::class, 'rejectPayment'])->name('payments.reject');
        Route::post('/payments/{payment}/notes', [AdminPaymentController::class, 'updateNotes'])->name('payments.notes');

        Route::post('/orders/{order}/reject-payment', [AdminOrderController::class, 'rejectPayment'])->name('orders.reject-payment');

        // Admin reviews (tách khỏi user review)
        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::patch('/reviews/{review}/toggle', [AdminReviewController::class, 'updateStatus'])->name('reviews.toggle');
        Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

        Route::get('/reports', [AdminReport::class, 'view'])->name('reports.view');
        Route::get('/reports/revenue/daily', [AdminReport::class, 'revenueDaily']);
        Route::get('/reports/revenue/monthly', [AdminReport::class, 'revenueMonthly']);
        Route::get('/reports/revenue/method', [AdminReport::class, 'revenueByMethod']);
        Route::get('/reports/bestsellers', [AdminReport::class, 'bestSellers']);

        Route::get('/tickets', [TicketAdminController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/{ticket}', [TicketAdminController::class, 'show'])->name('tickets.show');
        Route::post('/tickets/{ticket}/reply', [TicketAdminController::class, 'reply'])->name('tickets.reply');
        Route::post('/tickets/{ticket}/close', [TicketAdminController::class, 'close'])->name('tickets.close');

        Route::get('/analytics/funnel', [AnalyticsController::class, 'overview'])->name('analytics.funnel');
        Route::get('/statistics', [StatisticsController::class, 'index'])->name('statistics');
    });
});

// Static pages
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

Route::middleware('auth')->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
});