<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\DepositController as AdminDepositController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\SepayController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/About', [HomeController::class, 'about'])->name('about');
Route::get('/Contact', [HomeController::class, 'contact'])->name('contact.index');
Route::post('/Contact', [HomeController::class, 'contactSubmit'])->name('contact.submit');
Route::get('/Business', [HomeController::class, 'business'])->name('business');

// Product & Category
Route::get('/category/{slug}', [ProductController::class, 'category'])->name('category');
Route::get('/product/{slug}', [ProductController::class, 'detail'])->name('product.detail');
Route::get('/Search', [ProductController::class, 'search'])->name('search');

Route::get('/Blog', [HomeController::class, 'blog'])->name('blog.index');
Route::get('/Blog/{slug}', [HomeController::class, 'blogDetail'])->name('blog.detail');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon');
Route::post('/cart/coupon/remove', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::post('/checkout', [CartController::class, 'processOrder'])->name('cart.process');
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
});

Route::prefix('Auth')->group(function () {
    Route::get('/Login', [AuthController::class, 'login'])->name('login');
    Route::post('/Login', [AuthController::class, 'loginPost']);
    Route::get('/Register', [AuthController::class, 'register'])->name('register');
    Route::post('/Register', [AuthController::class, 'registerPost']);
    Route::post('/Logout', [AuthController::class, 'logout'])->name('logout');
    
    // Quên mật khẩu
    Route::get('/ForgotPassword', [AuthController::class, 'forgotPassword'])->name('password.request');
    Route::post('/ForgotPassword', [AuthController::class, 'forgotPasswordPost'])->name('password.email');
    Route::get('/ResetPassword/{token}', [AuthController::class, 'resetPassword'])->name('password.reset');
    Route::post('/ResetPassword', [AuthController::class, 'resetPasswordPost'])->name('password.update');
});

Route::middleware(['auth'])->group(function () {
    Route::prefix('user')->group(function () {
        Route::get('/profile', [HomeController::class, 'profile'])->name('user.profile');
        Route::post('/profile', [HomeController::class, 'profileUpdate']);
        // Address Book
        Route::post('/address', [HomeController::class, 'addressStore'])->name('user.address.store');
        Route::post('/address/update', [HomeController::class, 'addressUpdate'])->name('user.address.update');
        Route::delete('/address/{id}', [HomeController::class, 'addressDelete'])->name('user.address.delete');
        
        Route::get('/change-password', [HomeController::class, 'changePassword'])->name('user.change_password');
        Route::post('/change-password', [HomeController::class, 'changePasswordUpdate']);
        Route::get('/history', [HomeController::class, 'history'])->name('user.history');
        Route::get('/deposit', [DepositController::class, 'index'])->name('user.deposit');
        Route::post('/deposit', [DepositController::class, 'create']);
        Route::post('/deposit/cancel', [DepositController::class, 'cancel'])->name('user.deposit.cancel');
    });
});

Route::middleware(['auth', 'admin'])->prefix('Admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    
    Route::resource('users', AdminUserController::class)->names('admin.users');
    Route::resource('products', AdminProductController::class)->names('admin.products');
    Route::resource('categories', AdminCategoryController::class)->names('admin.categories');
    Route::resource('orders', AdminOrderController::class)->names('admin.orders');
    Route::resource('coupons', AdminCouponController::class)->names('admin.coupons');
    Route::resource('blogs', AdminBlogController::class)->names('admin.blogs');
    Route::resource('deposits', AdminDepositController::class)->names('admin.deposits');
    Route::resource('contacts', AdminContactController::class)->names('admin.contacts');

    Route::get('/settings', [AdminSettingController::class, 'index'])->name('admin.settings.index');
    Route::post('/settings', [AdminSettingController::class, 'update'])->name('admin.settings.update');
});

// Sepay Webhook
Route::post('/api/sepay/webhook', [SepayController::class, 'webhook'])->name('sepay.webhook');
