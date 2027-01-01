<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminListController;
use App\Http\Controllers\AdminRecordController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\AdminContentController;
use App\Http\Controllers\GopinathAlankarCatalogueController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

$cataloguePath = '(?:'.implode('|', array_map(
    fn (string $path) => preg_quote($path, '#'),
    config('gopinath-alankar.catalogue_paths')
)).')';

Route::get('/', [GopinathAlankarCatalogueController::class, 'landing'])->name('home');
Route::get('/clear', function () {
    abort_unless(auth('admin')->user()?->is_active, 403);
    Artisan::call('optimize:clear');
    return response('Application cache cleared.', 200);
})->middleware('auth:admin')->name('maintenance.clear');
Route::get('/gopinath', [StorefrontController::class, 'home'])->name('gopinath.home');
Route::get('{selection}/design/{product:slug}', [GopinathAlankarCatalogueController::class, 'product'])
    ->where('selection', $cataloguePath)->name('gopinath-alankar.product');
Route::get('{selection}', GopinathAlankarCatalogueController::class)
    ->where('selection', $cataloguePath)->name('gopinath-alankar.catalogue');

// Preserve old indexed URLs after removing the public brand prefix.
Route::get('gopinath-alankar/catalogue/{selection}/design/{slug}', function (Request $request, string $selection, string $slug) {
    return redirect()->route('gopinath-alankar.product', ['selection' => $selection, 'product' => $slug] + $request->query(), 301);
})->where('selection', $cataloguePath);
Route::get('gopinath-alankar/catalogue/{selection}', function (Request $request, string $selection) {
    return redirect()->route('gopinath-alankar.catalogue', ['selection' => $selection] + $request->query(), 301);
})->where('selection', $cataloguePath);

Route::name('gopinath-alankar.')->group(function () use ($cataloguePath) {
    foreach (['5-star-promises', 'jewellery-care', 'diamond-guide', 'faq'] as $page) {
        Route::view($page, "gopinath-alankar.$page")->name($page);
    }
    Route::view('about', 'store.info', ['page' => 'about'])->name('about');
    Route::view('privacy-policy', 'store.info', ['page' => 'privacy'])->name('privacy-policy');
    Route::view('terms-and-conditions', 'store.info', ['page' => 'terms'])->name('terms-and-conditions');
    Route::get('store-locator', [StorefrontController::class, 'stores'])->name('store-locator');
    Route::view('contact', 'store.contact')->name('contact');
    Route::get('catalogue/{selection}/design/{slug}', function (GopinathAlankarCatalogueController $catalogue, string $selection, string $slug) {
        return $catalogue->design($slug);
    })->where('selection', $cataloguePath);
    Route::get('catalogue/{selection}', function (Request $request, string $selection) {
        return redirect()->route('gopinath-alankar.catalogue', ['selection' => $selection] + $request->query(), 301);
    })->where('selection', $cataloguePath);
    Route::get('design/{slug}', [GopinathAlankarCatalogueController::class, 'design'])->name('design');
    Route::get('gold-rate', [GopinathAlankarCatalogueController::class, 'goldRate'])->name('gold-rate');
    Route::get('information/{page}', [GopinathAlankarCatalogueController::class, 'information'])->name('information');
});

Route::prefix('schemes')->name('schemes.')->group(function () {
    Route::get('/', [StorefrontController::class, 'schemes'])->name('index');
    Route::get('{scheme:slug}', [StorefrontController::class, 'scheme'])->name('show');

    Route::get('{scheme:slug}/join', [AccountController::class, 'joinScheme'])
        ->middleware(config('mobile.enabled') ? [] : ['auth:web', 'role:customer'])->name('join');
    Route::post('{scheme:slug}/enrol', [AccountController::class, 'enroll'])
        ->middleware(['auth:web', 'role:customer'])->name('enrol');
});

Route::prefix('jewellery')->group(function () {
    Route::get('/', GopinathAlankarCatalogueController::class)->name('catalogue');
    Route::get('{product:slug}', [StorefrontController::class, 'product'])->name('products.show');
});

Route::prefix('exchange')->controller(StorefrontController::class)->group(function () {
    Route::get('/', 'exchangeForm')->name('exchange');
    Route::post('/', 'exchange')->name('exchange.submit');
});

Route::get('/offers', [StorefrontController::class, 'offers'])->name('offers.index');
Route::get('/stores', [StorefrontController::class, 'stores'])->name('stores.index');
Route::view('/custom-design', 'store.custom-design')->name('custom-design');
Route::view('/terms', 'store.info', ['page' => 'terms'])->name('terms');
Route::view('/privacy', 'store.info', ['page' => 'privacy'])->name('privacy');
Route::post('/enquiries', [StorefrontController::class, 'enquire'])->name('enquiries.submit');
Route::post('/newsletter/subscribe', [StorefrontController::class, 'subscribe'])->name('newsletter.subscribe');

Route::view('/api/documentation', 'swagger')->name('swagger');
Route::post('/webhooks/razorpay', \App\Http\Controllers\RazorpayWebhookController::class)->name('webhooks.razorpay');

if (config('mobile.enabled')) {
    require __DIR__.'/mobile.php';
} else {
Route::middleware('guest:web')->group(function () {
    Route::get('/register', [AccountController::class, 'registerForm'])->name('register');
    Route::post('/register', [AccountController::class, 'register'])->middleware('throttle:6,1,customer-register')->name('register.submit');
    Route::get('/login', [AccountController::class, 'loginForm'])->name('login');
    Route::post('/login', [AccountController::class, 'login'])->middleware('throttle:8,1,customer-login')->name('login.submit');
});

}

Route::middleware(['auth:web', 'role:customer'])->group(function () {
    Route::post('/logout', [AccountController::class, 'logout'])->name('logout');
    Route::prefix('account')->name('account.')->controller(AccountController::class)->group(function () {
        Route::get('/', 'dashboard')->name('dashboard');
        Route::get('plans/{enrolment}/payment-options', 'paymentOptions')->name('payment-options');
        if (!config('mobile.enabled')) {
            Route::get('profile', 'profile')->name('profile');
            Route::put('profile', 'updateProfile')->name('profile.update');
        }
        Route::get('payments', 'payments')->name('payments');
        Route::get('enquiries', 'enquiries')->name('enquiries');
        Route::get('notifications', 'notifications')->name('notifications');

    });

    Route::post('/installments/{installment}/pay', [AccountController::class, 'pay'])->name('installments.pay');
    Route::post('/payments/{payment}/confirm', [AccountController::class, 'confirmPayment'])->name('payments.confirm');
    Route::get('/receipts/{payment}', [AccountController::class, 'receipt'])->name('receipts.show');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::view('login', 'admin.login')->name('login');
        Route::post('login', [AccountController::class, 'login'])->middleware('throttle:8,1')->name('login.submit');
    });

    Route::middleware(['auth:admin', 'role:admin,staff', 'cache.headers:private;no_store;no_cache;must_revalidate'])->group(function () {
        Route::post('logout', [AccountController::class, 'logout'])->name('logout');

        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('dashboard/ajax-list', [AdminController::class, 'ajaxList'])->name('dashboard.ajax-list');

        Route::prefix('profile')->name('profile.')->controller(AdminProfileController::class)->group(function () {
            Route::get('/', 'edit')->name('edit');
            Route::get('photo', 'photo')->name('photo');

            Route::post('photo', 'upload')->name('upload');
            Route::put('/', 'update')->middleware('throttle:10,1')->name('update');
            Route::put('password', 'password')->middleware('throttle:6,1')->name('password');
            Route::delete('photo', 'remove')->name('remove');
        });

        Route::prefix('offers')->name('offers.')->group(function () {
            Route::get('/', [AdminListController::class, 'index'])->defaults('module', 'offers')->name('index');
            Route::get('ajax-list', [AdminListController::class, 'ajax'])->defaults('module', 'offers')->name('ajax-list');
            Route::get('create', [AdminController::class, 'createOffer'])->name('add');
            Route::get('{offer}/edit', [AdminController::class, 'editOffer'])->name('edit');

            Route::post('/', [AdminController::class, 'saveOffer'])->name('store');
            Route::put('{offer}', [AdminController::class, 'updateOffer'])->name('update');
        });

        Route::prefix('schemes')->name('schemes.')->group(function () {
            Route::get('/', [AdminListController::class, 'index'])->defaults('module', 'schemes')->name('index');
            Route::get('ajax-list', [AdminListController::class, 'ajax'])->defaults('module', 'schemes')->name('ajax-list');
            Route::get('create', [AdminController::class, 'createScheme'])->name('add');
            Route::get('{scheme}/edit', [AdminController::class, 'editScheme'])->name('edit');

            Route::post('/', [AdminController::class, 'saveScheme'])->name('store');
            Route::put('{scheme}', [AdminController::class, 'updateScheme'])->name('update');
        });

        Route::prefix('customers')->name('customers.')->group(function () {
            Route::get('/', [AdminListController::class, 'index'])->defaults('module', 'customers')->name('index');
            Route::get('ajax-list', [AdminListController::class, 'ajax'])->defaults('module', 'customers')->name('ajax-list');
            Route::get('create', [AdminRecordController::class, 'create'])->defaults('module', 'customers')->name('add');
            Route::get('{id}/edit', [AdminRecordController::class, 'edit'])->whereNumber('id')->defaults('module', 'customers')->name('edit');

            Route::post('/', [AdminRecordController::class, 'store'])->defaults('module', 'customers')->name('store');
            Route::put('{id}', [AdminRecordController::class, 'update'])->whereNumber('id')->defaults('module', 'customers')->name('update');
            Route::post('{user}/toggle', [AdminController::class, 'toggleCustomer'])->name('status');
        });

        Route::prefix('enquiries')->name('enquiries.')->group(function () {
            Route::get('/', [AdminListController::class, 'index'])->defaults('module', 'enquiries')->name('index');
            Route::get('ajax-list', [AdminListController::class, 'ajax'])->defaults('module', 'enquiries')->name('ajax-list');
            Route::get('create', [AdminRecordController::class, 'create'])->defaults('module', 'enquiries')->name('add');
            Route::get('{id}/edit', [AdminRecordController::class, 'edit'])->whereNumber('id')->defaults('module', 'enquiries')->name('edit');

            Route::post('/', [AdminRecordController::class, 'store'])->defaults('module', 'enquiries')->name('store');
            Route::put('{id}', [AdminRecordController::class, 'update'])->whereNumber('id')->defaults('module', 'enquiries')->name('update');
        });

        Route::prefix('exchange-enquiries')->name('exchanges.')->group(function () {
            Route::get('/', [AdminListController::class, 'index'])->defaults('module', 'exchanges')->name('index');
            Route::get('ajax-list', [AdminListController::class, 'ajax'])->defaults('module', 'exchanges')->name('ajax-list');
            Route::get('create', [AdminRecordController::class, 'create'])->defaults('module', 'exchanges')->name('add');
            Route::get('{exchange}/edit', [AdminController::class, 'editExchange'])->name('edit');

            Route::post('/', [AdminRecordController::class, 'store'])->defaults('module', 'exchanges')->name('store');
            Route::patch('{exchange}', [AdminController::class, 'updateExchange'])->name('update');
        });

        Route::prefix('enrolments')->name('enrolments.')->group(function () {
            Route::get('/', [AdminListController::class, 'index'])->defaults('module', 'enrolments')->name('index');
            Route::get('ajax-list', [AdminListController::class, 'ajax'])->defaults('module', 'enrolments')->name('ajax-list');
            Route::get('create', [AdminRecordController::class, 'create'])->defaults('module', 'enrolments')->name('add');
            Route::get('{id}/edit', [AdminRecordController::class, 'edit'])->whereNumber('id')->defaults('module', 'enrolments')->name('edit');

            Route::post('/', [AdminRecordController::class, 'store'])->defaults('module', 'enrolments')->name('store');
            Route::put('{id}', [AdminRecordController::class, 'update'])->whereNumber('id')->defaults('module', 'enrolments')->name('update');
            Route::post('{customerScheme}/activate', [AdminController::class, 'activate'])->name('activate');
        });

        Route::prefix('installments')->name('installments.')->group(function () {
            Route::get('/', [AdminListController::class, 'index'])->defaults('module', 'installments')->name('index');
            Route::get('ajax-list', [AdminListController::class, 'ajax'])->defaults('module', 'installments')->name('ajax-list');
            Route::get('create', [AdminRecordController::class, 'create'])->defaults('module', 'installments')->name('add');
            Route::get('{id}/edit', [AdminRecordController::class, 'edit'])->whereNumber('id')->defaults('module', 'installments')->name('edit');

            Route::post('/', [AdminRecordController::class, 'store'])->defaults('module', 'installments')->name('store');
            Route::put('{id}', [AdminRecordController::class, 'update'])->whereNumber('id')->defaults('module', 'installments')->name('update');
            Route::post('{installment}/cash', [AdminController::class, 'cashPayment'])->name('cash');
        });

        Route::prefix('payments')->name('payments.')->group(function () {
            Route::get('/', [AdminController::class, 'payments'])->name('index');
            Route::get('ajax-list', [AdminListController::class, 'ajax'])->defaults('module', 'payments')->name('ajax-list');
            Route::get('create', [AdminRecordController::class, 'create'])->defaults('module', 'payments')->name('add');
            Route::get('{payment}/receipt', [AccountController::class, 'receipt'])->name('receipt');
            Route::get('{id}/edit', [AdminRecordController::class, 'edit'])->whereNumber('id')->defaults('module', 'payments')->name('edit');

            Route::post('/', [AdminRecordController::class, 'store'])->defaults('module', 'payments')->name('store');
            Route::put('{id}', [AdminRecordController::class, 'update'])->whereNumber('id')->defaults('module', 'payments')->name('update');
        });

        Route::get('content', [AdminListController::class, 'index'])->name('content');

        Route::prefix('content/settings')->name('content.settings.')->group(function () {
            Route::get('edit', [AdminContentController::class, 'editSettings'])->name('edit');
            Route::put('/', [AdminContentController::class, 'saveSettings'])->name('update');
        });

        Route::prefix('content/products')->name('products.')->group(function () {
            Route::get('/', [AdminListController::class, 'index'])->defaults('module', 'products')->name('index');
            Route::get('ajax-list', [AdminListController::class, 'ajax'])->defaults('module', 'products')->name('ajax-list');
            Route::get('create', [AdminContentController::class, 'create'])->defaults('section', 'products')->name('add');
            Route::get('{product}/edit', [AdminContentController::class, 'editProduct'])->name('edit');

            Route::post('/', [AdminContentController::class, 'saveProduct'])->name('store');
            Route::put('{product}', [AdminContentController::class, 'updateProduct'])->name('update');
            Route::delete('{product}', [AdminContentController::class, 'deleteProduct'])->name('destroy');
        });

        Route::prefix('content/categories')->name('categories.')->group(function () {
            Route::get('/', [AdminListController::class, 'index'])->defaults('module', 'categories')->name('index');
            Route::get('ajax-list', [AdminListController::class, 'ajax'])->defaults('module', 'categories')->name('ajax-list');
            Route::get('create', [AdminContentController::class, 'create'])->defaults('section', 'categories')->name('add');
            Route::get('{id}/edit', [AdminRecordController::class, 'edit'])->whereNumber('id')->defaults('module', 'categories')->name('edit');

            Route::post('/', [AdminContentController::class, 'saveCategory'])->name('store');
            Route::put('{id}', [AdminRecordController::class, 'update'])->whereNumber('id')->defaults('module', 'categories')->name('update');
            Route::post('{id}/toggle', [AdminContentController::class, 'toggle'])->whereNumber('id')->defaults('type', 'category')->name('status');
            Route::delete('{category}', [AdminContentController::class, 'deleteCategory'])->name('destroy');
        });

        Route::prefix('content/banners')->name('banners.')->group(function () {
            Route::get('/', [AdminListController::class, 'index'])->defaults('module', 'banners')->name('index');
            Route::get('ajax-list', [AdminListController::class, 'ajax'])->defaults('module', 'banners')->name('ajax-list');
            Route::get('create', [AdminContentController::class, 'create'])->defaults('section', 'banners')->name('add');
            Route::get('{id}/edit', [AdminRecordController::class, 'edit'])->whereNumber('id')->defaults('module', 'banners')->name('edit');

            Route::post('/', [AdminContentController::class, 'saveBanner'])->name('store');
            Route::put('{id}', [AdminRecordController::class, 'update'])->whereNumber('id')->defaults('module', 'banners')->name('update');
            Route::post('{id}/toggle', [AdminContentController::class, 'toggle'])->whereNumber('id')->defaults('type', 'banner')->name('status');
        });

        Route::prefix('content/promises')->name('promises.')->group(function () {
            Route::get('/', [AdminListController::class, 'index'])->defaults('module', 'promises')->name('index');
            Route::get('ajax-list', [AdminListController::class, 'ajax'])->defaults('module', 'promises')->name('ajax-list');
            Route::get('create', [AdminContentController::class, 'create'])->defaults('section', 'promises')->name('add');
            Route::get('{id}/edit', [AdminRecordController::class, 'edit'])->whereNumber('id')->defaults('module', 'promises')->name('edit');

            Route::post('/', [AdminContentController::class, 'savePromise'])->name('store');
            Route::put('{id}', [AdminRecordController::class, 'update'])->whereNumber('id')->defaults('module', 'promises')->name('update');
            Route::post('{id}/toggle', [AdminContentController::class, 'toggle'])->whereNumber('id')->defaults('type', 'promise')->name('status');
        });

        Route::prefix('content/stories')->name('stories.')->group(function () {
            Route::get('/', [AdminListController::class, 'index'])->defaults('module', 'stories')->name('index');
            Route::get('ajax-list', [AdminListController::class, 'ajax'])->defaults('module', 'stories')->name('ajax-list');
            Route::get('create', [AdminContentController::class, 'create'])->defaults('section', 'stories')->name('add');
            Route::get('{id}/edit', [AdminRecordController::class, 'edit'])->whereNumber('id')->defaults('module', 'stories')->name('edit');

            Route::post('/', [AdminContentController::class, 'saveStory'])->name('store');
            Route::put('{id}', [AdminRecordController::class, 'update'])->whereNumber('id')->defaults('module', 'stories')->name('update');
            Route::post('{id}/toggle', [AdminContentController::class, 'toggle'])->whereNumber('id')->defaults('type', 'story')->name('status');
        });

        Route::prefix('content/locations')->name('locations.')->group(function () {
            Route::get('/', [AdminListController::class, 'index'])->defaults('module', 'locations')->name('index');
            Route::get('ajax-list', [AdminListController::class, 'ajax'])->defaults('module', 'locations')->name('ajax-list');
            Route::get('create', [AdminContentController::class, 'create'])->defaults('section', 'locations')->name('add');
            Route::get('{location}/edit', [AdminContentController::class, 'editLocation'])->name('edit');

            Route::post('/', [AdminContentController::class, 'saveLocation'])->name('store');
            Route::put('{location}', [AdminContentController::class, 'updateLocation'])->name('update');
            Route::post('{id}/toggle', [AdminContentController::class, 'toggle'])->whereNumber('id')->defaults('type', 'location')->name('status');
        });

        Route::prefix('content/subscribers')->name('subscribers.')->group(function () {
            Route::get('/', [AdminListController::class, 'index'])->defaults('module', 'subscribers')->name('index');
            Route::get('ajax-list', [AdminListController::class, 'ajax'])->defaults('module', 'subscribers')->name('ajax-list');
            Route::get('create', [AdminRecordController::class, 'create'])->defaults('module', 'subscribers')->name('add');
            Route::get('{id}/edit', [AdminRecordController::class, 'edit'])->whereNumber('id')->defaults('module', 'subscribers')->name('edit');

            Route::post('/', [AdminRecordController::class, 'store'])->defaults('module', 'subscribers')->name('store');
            Route::put('{id}', [AdminRecordController::class, 'update'])->whereNumber('id')->defaults('module', 'subscribers')->name('update');
            Route::post('{id}/toggle', [AdminContentController::class, 'toggle'])->whereNumber('id')->defaults('type', 'subscriber')->name('status');
        });

        // Previously issued links and forms using shared record URLs.
        Route::prefix('records/{module}')->name('records.')->group(function () {
            Route::get('ajax-list', [AdminListController::class, 'ajax'])->name('ajax');
            Route::get('create', [AdminRecordController::class, 'create'])->name('create');
            Route::get('{id}/edit', [AdminRecordController::class, 'edit'])->whereNumber('id')->name('edit');

            Route::post('/', [AdminRecordController::class, 'store'])->name('store');
            Route::put('{id}', [AdminRecordController::class, 'update'])->whereNumber('id')->name('update');
        });

        Route::post('content/{type}/{id}/toggle', [AdminContentController::class, 'toggle'])
            ->whereNumber('id')->name('content.toggle');
    });
});
