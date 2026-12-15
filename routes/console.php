<?php

use App\Models\Product;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('gopinath:send-reminders')->dailyAt('09:00');

Artisan::command('catalogue:url {product : Product SKU or slug} {--relative : Print only the local path}', function () {
    $identifier = $this->argument('product');
    $product = Product::where('is_active', true)->with('category')
        ->where(fn ($query) => $query->where('sku', $identifier)->orWhere('slug', $identifier))->first();
    if (!$product) {
        $this->error('No active design matches that SKU or slug.');

        return 1;
    }

    $this->line($product->catalogueUrl(!$this->option('relative')));
})->purpose('Generate the canonical storefront URL for a design');
