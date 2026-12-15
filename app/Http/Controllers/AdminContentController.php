<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\CustomerStory;
use App\Models\HomeBanner;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\StorefrontSetting;
use App\Models\StorePromise;
use App\Models\NewsletterSubscriber;
use App\Models\StoreLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class AdminContentController extends Controller
{
    private function authorizeStaff(): void { abort_unless(in_array(auth()->user()->role, ['admin', 'staff'], true), 403); }

    public function editSettings()
    {
        $this->authorizeStaff();
        $settings = StorefrontSetting::query()->pluck('setting_value', 'setting_key');
        return view('admin.content.settings.edit', compact('settings'));
    }

    public function create(string $section)
    {
        $this->authorizeStaff();
        $categories = in_array($section, ['categories', 'products'], true)
            ? ProductCategory::with('parent')->orderBy('sort_order')->get()
            : [];

        return view("admin.content.$section.create", compact('categories'));
    }

    public function editProduct(Product $product)
    {
        $this->authorizeStaff();
        $categories = ProductCategory::with('parent')->orderBy('sort_order')->get();
        return view('admin.content.products.edit', compact('product', 'categories'));
    }

    public function editLocation(StoreLocation $location)
    {
        $this->authorizeStaff();
        return view('admin.content.locations.edit', compact('location'));
    }

    public function saveSettings(Request $request)
    {
        $this->authorizeStaff();
        $data = $request->validate([
            'brand_name' => ['required', 'string', 'max:120'], 'tagline' => ['nullable', 'string', 'max:200'],
            'store_address' => ['nullable', 'string', 'max:1000'], 'store_hours' => ['nullable', 'string', 'max:200'],
            'store_phone' => ['nullable', 'string', 'max:40'], 'store_whatsapp' => ['nullable', 'string', 'max:40'],
            'store_email' => ['nullable', 'email', 'max:190'], 'gold_rate_22k' => ['nullable', 'numeric', 'min:0'],
            'gold_rate_updated_at' => ['nullable', 'string', 'max:100'], 'footer_note' => ['nullable', 'string', 'max:500'],
            'brand_logo' => ['nullable', 'image', 'max:4096'], 'app_promo_title' => ['nullable', 'string', 'max:200'],
            'app_promo_text' => ['nullable', 'string', 'max:1000'], 'app_promo_url' => ['nullable', 'url', 'max:500'],
        ]);
        foreach ($request->except(['_token', '_method', 'brand_logo']) as $key => $value) {
            if (array_key_exists($key, $data)) StorefrontSetting::updateOrCreate(['setting_key' => $key], ['setting_value' => $value]);
        }
        if ($request->hasFile('brand_logo')) StorefrontSetting::updateOrCreate(['setting_key' => 'brand_logo'], ['setting_value' => $request->file('brand_logo')->store('storefront', 'public')]);
        Cache::flush();
        AuditLog::record($request, 'storefront.settings.updated');
        return to_route('admin.content')->with('success', 'Storefront settings updated.');
    }

    public function saveCategory(Request $request)
    {
        $this->authorizeStaff();
        $data = $request->validate(['name' => ['required', 'string', 'max:120'], 'parent_id' => ['nullable', 'exists:product_categories,id'], 'sort_order' => ['nullable', 'integer', 'min:0'], 'image' => ['nullable', 'image', 'max:4096']]);
        $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(5));
        $data['image_path'] = $request->file('image')?->store('categories', 'public');
        $data['is_active'] = $request->boolean('is_active');
        unset($data['image']);
        $category = ProductCategory::create($data);
        AuditLog::record($request, 'storefront.category.created', $category);
        return to_route("admin.categories.index")->with('success', 'Category created.');
    }

    public function deleteCategory(Request $request, ProductCategory $category)
    {
        $this->authorizeStaff();
        abort_if($category->children()->exists() || $category->products()->exists(), 422, 'Move or remove its subcategories and products first.');
        $category->delete();
        AuditLog::record($request, 'storefront.category.deleted', $category);
        return to_route("admin.categories.index")->with('success', 'Category removed.');
    }

    public function saveProduct(Request $request)
    {
        $this->authorizeStaff();
        $data = $request->validate(['name' => ['required', 'string', 'max:180'], 'category_id' => ['nullable', 'exists:product_categories,id'], 'sku' => ['nullable', 'string', 'max:100', 'unique:products,sku'], 'metal' => ['nullable', 'string', 'max:40'], 'purity' => ['nullable', 'string', 'max:40'], 'short_description' => ['nullable', 'string', 'max:2000'], 'price' => ['nullable', 'numeric', 'min:0'], 'collection_slug' => ['nullable', 'string', 'max:100'], 'occasion' => ['nullable', 'string', 'max:60'], 'weight_grams' => ['nullable', 'numeric', 'min:0', 'max:999999'], 'sort_order' => ['nullable', 'integer', 'min:0'], 'image' => ['required', 'image', 'max:5120']]);
        $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(5));
        $data['image_path'] = $request->file('image')->store('products', 'public');
        $data['is_featured'] = $request->boolean('is_featured'); $data['is_active'] = $request->boolean('is_active'); unset($data['image']);
        $product = Product::create($data);
        AuditLog::record($request, 'storefront.product.created', $product);
        return to_route("admin.products.index")->with('success', 'Product added to the catalogue.');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $this->authorizeStaff();
        $data = $request->validate(['name' => ['required', 'string', 'max:180'], 'category_id' => ['nullable', 'exists:product_categories,id'], 'sku' => ['nullable', 'string', 'max:100', 'unique:products,sku,'.$product->id], 'metal' => ['nullable', 'string', 'max:40'], 'purity' => ['nullable', 'string', 'max:40'], 'short_description' => ['nullable', 'string', 'max:2000'], 'price' => ['nullable', 'numeric', 'min:0'], 'collection_slug' => ['nullable', 'string', 'max:100'], 'occasion' => ['nullable', 'string', 'max:60'], 'weight_grams' => ['nullable', 'numeric', 'min:0', 'max:999999'], 'sort_order' => ['nullable', 'integer', 'min:0'], 'image' => ['nullable', 'image', 'max:5120']]);
        $data['is_featured'] = $request->boolean('is_featured'); $data['is_active'] = $request->boolean('is_active');
        if ($request->hasFile('image')) $data['image_path'] = $request->file('image')->store('products', 'public');
        unset($data['image']);
        $product->update($data);
        AuditLog::record($request, 'storefront.product.updated', $product);
        return to_route("admin.products.index")->with('success', 'Product updated.');
    }

    public function deleteProduct(Request $request, Product $product)
    {
        $this->authorizeStaff();
        $product->delete();
        AuditLog::record($request, 'storefront.product.deleted', $product);
        return to_route("admin.products.index")->with('success', 'Product removed.');
    }

    public function saveBanner(Request $request)
    {
        $this->authorizeStaff();
        $data = $request->validate(['eyebrow' => ['nullable', 'string', 'max:120'], 'title' => ['required', 'string', 'max:180'], 'subtitle' => ['nullable', 'string', 'max:1000'], 'button_label' => ['nullable', 'string', 'max:80'], 'button_url' => ['nullable', 'string', 'max:500'], 'sort_order' => ['nullable', 'integer', 'min:0'], 'image' => ['required', 'image', 'max:8192']]);
        $data['image_path'] = $request->file('image')->store('banners', 'public'); $data['is_active'] = $request->boolean('is_active'); unset($data['image']);
        $banner = HomeBanner::create($data);
        AuditLog::record($request, 'storefront.banner.created', $banner);
        return to_route("admin.banners.index")->with('success', 'Homepage banner created.');
    }

    public function savePromise(Request $request)
    {
        $this->authorizeStaff(); $data = $request->validate(['icon' => ['nullable', 'string', 'max:20'], 'title' => ['required', 'string', 'max:120'], 'description' => ['nullable', 'string', 'max:500'], 'sort_order' => ['nullable', 'integer', 'min:0']]); $data['is_active'] = $request->boolean('is_active');
        $promise = StorePromise::create($data);
        AuditLog::record($request, 'storefront.promise.created', $promise);
        return to_route("admin.promises.index")->with('success', 'Store promise added.');
    }

    public function saveStory(Request $request)
    {
        $this->authorizeStaff(); $data = $request->validate(['customer_name' => ['required', 'string', 'max:120'], 'quote' => ['required', 'string', 'max:1000'], 'rating' => ['required', 'integer', 'between:1,5'], 'location' => ['nullable', 'string', 'max:120'], 'sort_order' => ['nullable', 'integer', 'min:0']]); $data['is_active'] = $request->boolean('is_active');
        $story = CustomerStory::create($data);
        AuditLog::record($request, 'storefront.story.created', $story);
        return to_route("admin.stories.index")->with('success', 'Customer story added.');
    }

    public function saveLocation(Request $request)
    {
        $this->authorizeStaff();
        $data = $request->validate(['name' => ['required', 'string', 'max:150'], 'address' => ['required', 'string', 'max:1000'], 'city' => ['nullable', 'string', 'max:120'], 'state' => ['nullable', 'string', 'max:120'], 'pincode' => ['nullable', 'string', 'max:20'], 'phone' => ['nullable', 'string', 'max:40'], 'whatsapp' => ['nullable', 'string', 'max:40'], 'hours' => ['nullable', 'string', 'max:200'], 'map_url' => ['nullable', 'url', 'max:500'], 'sort_order' => ['nullable', 'integer', 'min:0']]);
        $data['is_active'] = $request->boolean('is_active');
        $location = StoreLocation::create($data);
        AuditLog::record($request, 'storefront.location.created', $location);
        return to_route("admin.locations.index")->with('success', 'Store location added.');
    }

    public function updateLocation(Request $request, StoreLocation $location)
    {
        $this->authorizeStaff();
        $data = $request->validate(['name' => ['required', 'string', 'max:150'], 'address' => ['required', 'string', 'max:1000'], 'city' => ['nullable', 'string', 'max:120'], 'state' => ['nullable', 'string', 'max:120'], 'pincode' => ['nullable', 'string', 'max:20'], 'phone' => ['nullable', 'string', 'max:40'], 'whatsapp' => ['nullable', 'string', 'max:40'], 'hours' => ['nullable', 'string', 'max:200'], 'map_url' => ['nullable', 'url', 'max:500'], 'sort_order' => ['nullable', 'integer', 'min:0']]);
        $data['is_active'] = $request->boolean('is_active');
        $location->update($data);
        AuditLog::record($request, 'storefront.location.updated', $location);
        return to_route("admin.locations.index")->with('success', 'Store location updated.');
    }

    public function toggle(Request $request)
    {
        $type = $request->route('type');
        $id = (int) $request->route('id');
        $this->authorizeStaff();
        $map = ['category' => ProductCategory::class, 'banner' => HomeBanner::class, 'promise' => StorePromise::class, 'story' => CustomerStory::class, 'subscriber' => NewsletterSubscriber::class, 'location' => StoreLocation::class];
        abort_unless(isset($map[$type]), 404);
        $model = $map[$type]::findOrFail($id); $model->update(['is_active' => ! $model->is_active]);
        AuditLog::record($request, 'storefront.'.$type.'.toggled', $model);
        return to_route('admin.content')->with('success', ucfirst($type).' visibility updated.');
    }
}
