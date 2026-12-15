<?php

use App\Http\Controllers\MobileAccountController;
use App\Http\Controllers\KycReviewController;
use App\Http\Controllers\AccountController;
use Illuminate\Support\Facades\Route;

Route::controller(MobileAccountController::class)->middleware('guest:web')->group(function () {
    Route::post('/account/otp/send', 'send')->middleware('throttle:6,1,otp-send')->name('mobile.send');
    Route::post('/account/otp/verify', 'verify')->middleware('throttle:12,1,otp-verify')->name('mobile.verify');
});

Route::middleware(['auth:web', 'role:customer', 'cache.headers:private;no_store'])
    ->controller(MobileAccountController::class)->group(function () {
        Route::get('/account/profile', 'show')->name('account.profile');
        Route::post('/account/selection', [AccountController::class, 'selectScheme'])->name('account.select');
        Route::delete('/account/selection', [AccountController::class, 'clearSelection'])->name('account.selection.clear');
        Route::get('/account/verification', 'show')->name('verification.show');
        Route::post('/account/verification/details', 'details')->name('verification.details');
        Route::post('/account/verification/kyc', 'submit')->middleware('throttle:5,1,kyc')->name('verification.submit');
    });

Route::prefix('admin/kyc')->name('admin.kyc.')->middleware(['auth:admin', 'role:admin', 'cache.headers:private;no_store'])
    ->controller(KycReviewController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('{user}/document/{side?}', 'document')->whereIn('side', ['front', 'back'])->name('document');
        Route::post('{user}/decision', 'decide')->name('decide');
    });
