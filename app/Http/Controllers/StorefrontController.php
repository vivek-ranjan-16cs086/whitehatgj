<?php

namespace App\Http\Controllers;

use App\Http\Resources\StorefrontData;
use App\Models\Offer;
use App\Models\Scheme;
use App\Models\SchemeEnquiry;
use App\Models\HomeBanner;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\StorePromise;
use App\Models\CustomerStory;
use App\Models\StorefrontSetting;
use App\Models\NewsletterSubscriber;
use App\Models\StoreLocation;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    public function home()
    {
        $schemes = Scheme::where('is_active', true)->orderBy('duration_months')->get();
        $offers = Offer::where('is_active', true)->where(fn ($q) => $q->whereNull('starts_at')->orWhereDate('starts_at', '<=', today()))->where(fn ($q) => $q->whereNull('ends_at')->orWhereDate('ends_at', '>=', today()))->latest()->take(3)->get();
        $banners = HomeBanner::where('is_active', true)->orderBy('sort_order')->get();
        $categories = $this->categoryTree();
        $featuredProducts = Product::where('is_active', true)->where('is_featured', true)->with('category')->orderBy('sort_order')->take(8)->get();
        $promises = StorePromise::where('is_active', true)->orderBy('sort_order')->get();
        $stories = CustomerStory::where('is_active', true)->orderBy('sort_order')->take(6)->get();
        $settings = StorefrontSetting::query()->pluck('setting_value', 'setting_key');
        if (request()->routeIs('api.v1.*')) {
            $public = $settings->only(['brand_name', 'tagline', 'store_address', 'store_hours', 'store_phone',
                'store_whatsapp', 'store_email', 'footer_note', 'app_promo_title', 'app_promo_text', 'app_promo_url']);
            $public['logo_url'] = StorefrontData::image($settings->get('brand_logo'));

            return response()->json(['data' => [
                'settings' => $public,
                'new_arrivals' => Product::newArrivals()->map(StorefrontData::product(...)),
                'featured_products' => $featuredProducts->map(StorefrontData::product(...)),
                'categories' => $categories->map(StorefrontData::category(...)),
                'offers' => $offers->map(StorefrontData::offer(...)),
                'schemes' => $schemes->map(StorefrontData::scheme(...)),
                'banners' => $banners->map(fn ($banner) => $banner->only(['id', 'eyebrow', 'title', 'subtitle', 'button_label', 'button_url']) + [
                    'image_url' => StorefrontData::image($banner->image_path),
                    'mobile_image_url' => StorefrontData::image($banner->mobile_image_path ?? $banner->image_path),
                ]),
                'promises' => $promises->map->only(['id', 'icon', 'title', 'description']),
                'stories' => $stories->map->only(['id', 'customer_name', 'quote', 'rating', 'location']),
            ]]);
        }
        return view('welcome', compact('schemes', 'offers', 'banners', 'categories', 'featuredProducts', 'promises', 'stories', 'settings'));
    }

    private function categoryTree()
    {
        return ProductCategory::whereNull('parent_id')->where('is_active', true)
            ->with(['children' => fn ($query) => $query->where('is_active', true)])->orderBy('sort_order')->get();
    }

    public function categories()
    {
        return response()->json(['data' => $this->categoryTree()->map(StorefrontData::category(...))]);
    }

    public function schemes()
    {
        $schemes = Scheme::where('is_active', true)->orderBy('duration_months')->get();
        if (request()->routeIs('api.v1.*')) {
            return response()->json(['data' => $schemes->map(StorefrontData::scheme(...))]);
        }
        return view('store.schemes', compact('schemes'));
    }

    public function scheme(Request $request, Scheme $scheme)
    {
        abort_unless($scheme->is_active, 404);
        if ($request->routeIs('api.v1.*')) {
            return response()->json(['data' => StorefrontData::scheme($scheme)]);
        }
        $enrolment = $request->user()?->customerSchemes()
            ->where('scheme_id', $scheme->id)
            ->whereIn('status', ['pending', 'active'])
            ->latest('id')->first();

        $selectedAmount = config('mobile.enabled') && $request->user()
            ? \App\Models\SchemeSelection::whereKey($request->user()->id)->where('scheme_id', $scheme->id)->value('monthly_amount')
            : null;
        return view('store.scheme', compact('scheme', 'enrolment', 'selectedAmount'));
    }

    public function offers()
    {
        $offers = Offer::where('is_active', true)->where(fn ($query) => $query->whereNull('starts_at')->orWhereDate('starts_at', '<=', today()))->where(fn ($query) => $query->whereNull('ends_at')->orWhereDate('ends_at', '>=', today()))->latest()->get();
        if (request()->routeIs('api.v1.*')) {
            return response()->json(['data' => $offers->map(StorefrontData::offer(...))]);
        }
        return view('store.offers', compact('offers'));
    }

    public function stores(Request $request)
    {
        $request->validate(['city' => ['nullable', 'string', 'max:150']]);
        $locations = StoreLocation::where('is_active', true)
            ->when($request->filled('city'), fn ($query) => $query->whereRaw('LOWER(city) = ?', [strtolower($request->string('city')->value())]))
            ->orderBy('sort_order')->orderBy('name')->get();
        if ($request->routeIs('api.v1.*')) {
            return response()->json(['data' => $locations->map->only(['id', 'name', 'address', 'city',
                'state', 'pincode', 'phone', 'whatsapp', 'hours', 'map_url'])]);
        }
        return view('store.locations', compact('locations'));
    }

    public function catalogue(Request $request)
    {
        $query = Product::where('is_active', true)->with('category');
        if ($request->filled('q')) $query->where(fn ($builder) => $builder->where('name', 'like', '%'.$request->input('q').'%')->orWhere('sku', 'like', '%'.$request->input('q').'%')->orWhere('metal', 'like', '%'.$request->input('q').'%'));
        if ($request->filled('category')) $query->whereHas('category', fn ($builder) => $builder->where('slug', $request->input('category'))->orWhereHas('parent', fn ($parent) => $parent->where('slug', $request->input('category'))));
        if ($request->filled('min_price')) $query->where('price', '>=', $request->input('min_price'));
        if ($request->filled('max_price')) $query->where('price', '<=', $request->input('max_price'));
        $products = $query->orderByDesc('is_featured')->orderBy('sort_order')->paginate(24)->withQueryString();
        $categories = ProductCategory::where('is_active', true)->orderBy('sort_order')->get();
        return view('store.catalogue', compact('products', 'categories'));
    }

    public function product(Product $product)
    {
        abort_unless($product->is_active, 404);
        $product->load('category');
        return view('store.product', compact('product'));
    }

    public function enquire(Request $request)
    {
        $data = $request->validate(['scheme_id' => ['nullable', 'exists:schemes,id'], 'name' => ['required', 'string', 'max:150'], 'phone' => ['required', 'string', 'max:20'], 'email' => ['nullable', 'email', 'max:190'], 'message' => ['nullable', 'string', 'max:3000']]);
        $data['user_id'] = $request->user()?->id;
        SchemeEnquiry::create($data);
        if ($request->routeIs('api.v1.*')) {
            return response()->json(['message' => 'Enquiry received.'], 201);
        }
        return back()->with('success', 'Thank you. The Gopinath team will contact you about the plan.');
    }

    public function subscribe(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:190']]);
        NewsletterSubscriber::updateOrCreate(['email' => strtolower($data['email'])], ['is_active' => true]);
        if ($request->routeIs('api.v1.*')) {
            return response()->json(['message' => 'Subscription confirmed.']);
        }
        return back()->with('success', 'Thank you for subscribing. You are on the list for new designs and offers.');
    }

    public function exchangeForm() { return view('store.exchange'); }

    public function exchange(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:150'], 'phone' => ['required', 'string', 'max:20'], 'metal' => ['required', 'in:gold,silver'], 'estimated_weight' => ['nullable', 'numeric', 'min:0'], 'purity' => ['nullable', 'string', 'max:50'], 'image' => ['nullable', 'image', 'max:5120']]);
        $data['user_id'] = $request->user()?->id;
        if ($request->hasFile('image')) $data['image_path'] = $request->file('image')->store('exchange-enquiries', 'public');
        unset($data['image']);
        \App\Models\ExchangeEnquiry::create($data);
        if ($request->routeIs('api.v1.*')) {
            return response()->json(['message' => 'Exchange enquiry received.'], 201);
        }
        return back()->with('success', 'Your exchange enquiry has been received. Final valuation will be completed by our store team.');
    }
}
