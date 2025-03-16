<?php

use Illuminate\Support\Facades\Route;

//Controllers
use App\Http\Controllers\frontend\FrontendController;
use App\Http\Controllers\frontend\SubcriptionController;
use App\Http\Controllers\frontend\UserMessageController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\AuthController;
use App\Http\Controllers\admin\BannerController;
use App\Http\Controllers\admin\TestimonialController;
use App\Http\Controllers\admin\SocialLinkController;
use App\Http\Controllers\admin\ContactController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\SizeController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\frontend\AuthController as  FrontendAuthController;
use App\Http\Controllers\frontend\WishlistController;
use App\Http\Controllers\frontend\CheckoutController;
use App\Http\Controllers\frontend\CustomerReviewController;
use App\Http\Controllers\admin\SaleBarController;
use App\Http\Controllers\admin\OrderController;





//frontend Routes
Route::get('/' , [FrontendController::class , 'home'])->name('home');
Route::get('/contact-us' , [FrontendController::class , 'contactUs'])->name('contactUs');
Route::post('/subscription' , [SubcriptionController::class , 'subscription'])->name('subscription');
Route::post('/store' , [UserMessageController::class , 'store'])->name('store');
Route::get('/load-more-products', [FrontendController::class, 'loadMoreProducts'])->name('load.more.products');
Route::get('/terms-and-conditions', [FrontendController::class, 'termsAndConditions'])->name('terms.and.conditions');
Route::get('/customize', [FrontendController::class, 'customize'])->name('customize');



Route::view('/login' ,'frontend.auth.login')->name('login');
Route::view('/signup' , 'frontend.auth.signup')->name('signup');
Route::view('/forgot-password' , 'frontend.auth.forgot')->name('forgot');
Route::post('/register' , [FrontendAuthController::class , 'register'])->name('register');
Route::post('/authenticate' , [FrontendAuthController::class , 'authenticate'])->name('authenticate');uri:
Route::get('/logout' , [FrontendAuthController::class , 'logout'])->name('logout');



Route::group(['prefix' => 'product', 'as' => 'product.'], function () {
    Route::get('/{slug?}', [FrontendController::class, 'shop'])->name('shop');
    Route::get('/details/{slug}', [FrontendController::class , 'details'])->name('details');
    Route::post('/review/{id}',[CustomerReviewController::class , 'review'])->name('review');

});

Route::get('/wishlist', [WishlistController::class, 'wishlist'])->name('wishlist');
Route::post('/wishlist-post', [WishlistController::class, 'wishlistPost'])->name('wishlistPost');
Route::post('/cart', [WishlistController::class, 'cart'])->name('cart');


Route::get('/shopping-cart', [FrontendController::class, 'shoppingCart'])->name('shoppingCart');
Route::get('/checkout', [FrontendController::class, 'checkout'])->name('checkout');
Route::post('/checkoutPost', [CheckoutController::class, 'checkoutPost'])->name('checkoutPost');







//Admin Routes
Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {
    Route::view('/login', 'admin.auth.login')->name('login.get');
    Route::post('/auth', [AuthController::class, 'login'])->name('login');

    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::post('/reset_settings', [AuthController::class, 'resetSettings'])->name('resetSettings');
        Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


        Route::group(['prefix' => 'order', 'as' => 'order.'], function () {
            Route::get('/list' , [OrderController::class , 'list'])->name('list');
            Route::get('/view/{id}' , [OrderController::class , 'view'])->name('view');
            Route::post('/status' , [OrderController::class , 'status'])->name('status');
            Route::delete('/delete/{id}' , [OrderController::class , 'delete'])->name('delete');

        });


        Route::group(['prefix' => 'banner', 'as' => 'banner.'], function () {
            Route::get('/add', [BannerController::class, 'add'])->name('add');
            Route::get('/list', [BannerController::class, 'list'])->name('list');
            Route::get('/edit/{id}', [BannerController::class, 'edit'])->name('edit');
            Route::post('/store', [BannerController::class, 'store'])->name('store');
            Route::post('/update/{id}', [BannerController::class, 'update'])->name('update');
            Route::delete('/delete/{id}', [BannerController::class, 'delete'])->name('delete');
        });

        Route::group(['prefix' => 'testimonial', 'as' => 'testimonial.'], function () {
            Route::get('/add', [TestimonialController::class, 'add'])->name('add');
            Route::get('/list', [TestimonialController::class, 'list'])->name('list');
            Route::post('/store', [TestimonialController::class, 'store'])->name('store');
            Route::delete('/delete/{id}', [TestimonialController::class, 'delete'])->name('delete');
        });

        Route::group(['prefix' => 'social-link', 'as' => 'socialLinks.'], function () {
            Route::get('/add', [SocialLinkController::class, 'add'])->name('add');
            Route::post('/store', [SocialLinkController::class , 'store'])->name('store');
        });

        Route::group(['prefix' => 'contact-info', 'as' => 'contactInfo.'], function () {
            Route::get('/add', [ContactController::class , 'add'])->name('add');
            Route::post('/store', [ContactController::class , 'store'])->name('store');
        });

        Route::group(['prefix' => 'subscription', 'as' => 'subscription.'], function () {
            Route::get('/list', [SubcriptionController::class , 'list'])->name('list');
            Route::delete('/delete/{id}', [SubcriptionController::class , 'delete'])->name('delete');
            Route::post('/message', [SubcriptionController::class , 'message'])->name('message');
        });

        Route::group(['prefix' => 'user-message', 'as' => 'userMessage.'], function () {
            Route::get('/list', [UserMessageController::class , 'list'])->name('list');
            Route::delete('/delete/{id}', [UserMessageController::class , 'delete'])->name('delete');
        });

        Route::group(['prefix' => 'category', 'as' => 'category.'], function () {
            Route::get('/add', [CategoryController::class, 'add'])->name('add');
            Route::get('/list', [CategoryController::class, 'list'])->name('list');
            Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('edit');
            Route::post('/store', [CategoryController::class, 'store'])->name('store');
            Route::post('/update/{id}', [CategoryController::class, 'update'])->name('update');
            Route::delete('/delete/{id}', [CategoryController::class, 'delete'])->name('delete');
        });

        Route::group(['prefix' => 'size', 'as' => 'size.'], function () {
            Route::get('/add', [SizeController::class, 'add'])->name('add');
            Route::get('/list', [SizeController::class, 'list'])->name('list');
            Route::get('/edit/{id}', [SizeController::class, 'edit'])->name('edit');
            Route::post('/store', [SizeController::class, 'store'])->name('store');
            Route::post('/update/{id}', [SizeController::class, 'update'])->name('update');
            Route::delete('/delete/{id}', [SizeController::class, 'delete'])->name('delete');
        });

        Route::group(['prefix' => 'Product', 'as' => 'product.'], function () {
            Route::get('/add', [ProductController::class, 'add'])->name('add');
            Route::get('/list', [ProductController::class, 'list'])->name('list');
            Route::get('/review-list', [CustomerReviewController::class, 'reviewList'])->name('reviewList');
            Route::post('/toggle', [CustomerReviewController::class, 'toggle'])->name('toggle');
            Route::post('/store', [ProductController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('edit');
            Route::post('/update/{id}', [ProductController::class, 'update'])->name('update');
            Route::delete('/delete/{id}', [ProductController::class, 'delete'])->name('delete');
            Route::delete('/review-delete/{id}', [CustomerReviewController::class, 'reviewDelete'])->name('reviewDelete');

        });

        Route::group(['prefix' => 'sale-bar', 'as' => 'saleBar.'], function () {
            Route::get('/add', [SaleBarController::class, 'add'])->name('add');
            Route::post('/store', [SaleBarController::class , 'store'])->name('store');
        });



    });
});
