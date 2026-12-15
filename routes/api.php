<?php

use App\Http\Controllers\Api\CustomerAuthController;
use App\Http\Controllers\Api\CatalogueController;
use App\Http\Controllers\Api\StorefrontController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->middleware('throttle:120,1,storefront')->group(function () {
    if (config('mobile.enabled')) {
        Route::post('auth/otp/send', [CustomerAuthController::class, 'sendOtp'])->middleware('throttle:6,1,otp-send')->name('auth.otp.send');
        Route::post('auth/otp/verify', [CustomerAuthController::class, 'verifyOtp'])->middleware('throttle:12,1,otp-verify')->name('auth.otp.verify');
        Route::put('account/details', [CustomerAuthController::class, 'details'])->name('account.details');
        Route::post('account/kyc', [CustomerAuthController::class, 'submitKyc'])->middleware('throttle:5,1,kyc')->name('account.kyc');
    } else {
        Route::post('auth/register', [CustomerAuthController::class, 'register'])->middleware('throttle:6,1,customer-register')->name('auth.register');
        Route::post('auth/login', [CustomerAuthController::class, 'login'])->middleware('throttle:8,1,customer-login')->name('auth.login');
    }
    Route::get('auth/me', [CustomerAuthController::class, 'me'])->name('auth.me');
    Route::post('auth/logout', [CustomerAuthController::class, 'logout'])->name('auth.logout');

    Route::controller(CatalogueController::class)->group(function () {
        Route::get('products', '__invoke')->name('products');
        Route::get('products/{product:slug}', 'productDetails')->name('product');
        Route::get('gold-rate', 'goldRate')->name('gold-rate');
    });

    Route::controller(StorefrontController::class)->group(function () {
        Route::get('home', 'home')->name('home');
        Route::get('categories', 'categories')->name('categories');
        Route::get('offers', 'offers')->name('offers');
        Route::get('stores', 'stores')->name('stores');
        Route::get('schemes', 'schemes')->name('schemes');
        Route::get('schemes/{scheme:slug}', 'scheme')->name('scheme');

        Route::middleware('throttle:6,1,public-forms')->group(function () {
            Route::post('enquiries', 'enquire')->name('enquire');
            Route::post('exchange', 'exchange')->name('exchange');
            Route::post('newsletter/subscribe', 'subscribe')->name('subscribe');
        });
    });
});
