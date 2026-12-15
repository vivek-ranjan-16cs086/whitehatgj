<?php

namespace App\Http\Controllers;

use App\Http\Resources\StorefrontData;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Scheme;
use App\Models\StorefrontSetting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GopinathAlankarCatalogueController extends Controller
{
    public function design(string $slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->with('category')->firstOrFail();

        return redirect()->to($product->catalogueUrl(), 301);
    }

    public function product(string $selection, Product $product)
    {
        abort_unless($product->is_active && in_array($selection, config('gopinath-alankar.catalogue_paths'), true), 404);
        $product->load('category');

        if ($product->catalogueSelection() !== $selection) {
            return redirect()->to($product->catalogueUrl(), 301);
        }

        return $this->productDetails($product);
    }

    public function productDetails(Product $product)
    {
        abort_unless($product->is_active, 404);
        $product->loadMissing('category');
        $related = Product::where('is_active', true)
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->with('category')->orderByDesc('is_featured')->orderBy('id')->limit(4)->get();

        if (request()->routeIs('api.v1.*')) {
            return response()->json(['data' => StorefrontData::product($product),
                'related' => $related->map(StorefrontData::product(...))]);
        }

        return view('gopinath-alankar.design', compact('product', 'related'));
    }

    public function landing()
    {
        $newArrivals = Product::newArrivals();

        $schemes = Scheme::where('is_active', true)->whereIn('duration_months', [11, 12])
            ->orderBy('duration_months')->get();

        return view('gopinath-alankar.home', compact('newArrivals', 'schemes'));
    }

    public function goldRate()
    {
        $settings = StorefrontSetting::whereIn('setting_key', ['gold_rate_22k', 'gold_rate_updated_at'])
            ->pluck('setting_value', 'setting_key');

        if (request()->routeIs('api.v1.*')) {
            return response()->json(['data' => (object) $settings->all()]);
        }

        return view('gopinath-alankar.information', ['title' => "Today's Gold Rate", 'settings' => $settings]);
    }

    public function information(string $page)
    {
        $title = config('gopinath-alankar.information_pages')[$page] ?? null;
        abort_if($title === null, 404);

        if (view()->exists("gopinath-alankar.$page")) {
            return view("gopinath-alankar.$page");
        }

        return view('gopinath-alankar.information', ['title' => $title]);
    }

    public function __invoke(Request $request, string $selection = 'jewellery')
    {
        $api = $request->routeIs('api.v1.*');
        if ($api) {
            $selection = $request->validate(['selection' => ['sometimes', 'string', Rule::in(config('gopinath-alankar.catalogue_paths'))]])['selection'] ?? $selection;
        }
        abort_unless(in_array($selection, config('gopinath-alankar.catalogue_paths'), true), 404);

        $products = Product::query()->where('is_active', true)->with('category');
        $this->scopeSelection($products, $selection);

        $selectionQuery = clone $products;
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'metal' => ['nullable', 'string', 'max:40'],
            'purity' => ['nullable', 'string', 'max:40'],
            'occasion' => ['nullable', 'string', 'max:60'],
            'collection_slug' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:190'],
            'min_price' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
            'max_price' => ['nullable', 'numeric', 'min:0', 'max:9999999999', Rule::when($request->filled('min_price'), 'gte:min_price')],
            'sort' => ['nullable', Rule::in(['featured', 'newest', 'price-low', 'price-high', 'name'])],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $search = trim($filters['q'] ?? '');
        if ($search !== '') {
            foreach (preg_split('/\s+/', $search, -1, PREG_SPLIT_NO_EMPTY) as $term) {
                $products->where(fn (Builder $query) => $query
                    ->whereLike('name', '%'.$term.'%')
                    ->orWhereLike('sku', '%'.$term.'%')
                    ->orWhereLike('metal', '%'.$term.'%'));
            }
        }
        foreach (['metal', 'purity', 'occasion', 'collection_slug'] as $field) {
            if (isset($filters[$field])) {
                $products->where($field, $filters[$field]);
            }
        }
        if (isset($filters['category'])) {
            $products->whereHas('category', fn (Builder $category) => $category->where('slug', $filters['category']));
        }
        foreach (['min_price' => '>=', 'max_price' => '<='] as $field => $operator) {
            if (isset($filters[$field])) {
                $products->where('price', $operator, $filters[$field]);
            }
        }

        match ($filters['sort'] ?? 'featured') {
            'newest' => $products->orderByDesc('created_at')->orderByDesc('id'),
            'price-low' => $products->orderByRaw('price IS NULL')->orderBy('price'),
            'price-high' => $products->orderByRaw('price IS NULL')->orderByDesc('price'),
            'name' => $products->orderBy('name'),
            default => $products->orderByDesc('is_featured')->orderBy('sort_order'),
        };

        if ($request->boolean('suggestions') && ($api || $request->expectsJson())) {
            $matches = $search === '' ? [] : $products->orderBy('id')->limit(6)->get()
                ->map(fn (Product $product) => [
                    'name' => $product->name,
                    'url' => $product->catalogueUrl(),
                ] + ($api ? ['slug' => $product->slug] : []));

            return response()->json($api ? ['data' => $matches] : $matches);
        }

        $facets = [];
        foreach (['metal', 'purity', 'occasion', 'collection_slug'] as $field) {
            $facets[$field] = (clone $selectionQuery)->whereNotNull($field)->distinct()->orderBy($field)->pluck($field);
        }
        $categories = ProductCategory::where('is_active', true)->whereIn('id', $selectionQuery->select('category_id'))
            ->orderBy('name')->orderBy('id')->get();

        $page = $products->orderBy('id')->paginate(24)->withQueryString();
        if ($api) {
            return response()->json([
                'data' => $page->getCollection()->map(StorefrontData::product(...)),
                'meta' => ['page' => $page->currentPage(), 'last_page' => $page->lastPage(),
                    'per_page' => $page->perPage(), 'total' => $page->total()],
                'facets' => $facets,
                'categories' => $categories->map(StorefrontData::category(...)),
            ]);
        }

        return view('gopinath-alankar.catalogue', [
            'selection' => $selection,
            'title' => $selection === 'jewellery' ? 'All Jewellery' : Str::headline(Str::afterLast($selection, '/')),
            'filters' => $filters,
            'facets' => $facets,
            'categories' => $categories,
            'products' => $page,
        ]);
    }

    private function scopeSelection(Builder $products, string $selection): void
    {
        if ($selection === 'jewellery') {
            return;
        }
        if (str_ends_with($selection, '-collection')) {
            $products->where('collection_slug', $selection);

            return;
        }
        if (in_array($selection, ['gold', 'diamond', 'silver'], true)) {
            $products->whereRaw('LOWER(metal) = ?', [$selection]);

            return;
        }

        $leaf = Str::lower(Str::afterLast($selection, '/'));
        $root = Str::before($selection, '/');
        $type = preg_replace('/^(gold|diamond|silver)-/', '', $leaf);
        $aliases = array_unique([$leaf, $type, Str::singular($type), Str::plural($type)]);
        if ($type === 'pendant' || $type === 'pendent') {
            $aliases = array_merge($aliases, ['diamond-pendant', 'diamond-pendent']);
        }
        $paths = [$selection];
        if (!str_contains($selection, '/') && $selection !== 'gifts') {
            $paths = array_merge($paths, array_values(array_filter(config('gopinath-alankar.catalogue_paths'),
                fn (string $path) => substr_count($path, '/') === 1
                    && in_array(preg_replace('/^(gold|diamond|silver)-/', '', Str::afterLast($path, '/')), $aliases, true)
            )));
        }

        if (str_contains($selection, '/') && in_array($root, ['gold', 'diamond', 'silver'], true)) {
            $products->whereRaw('LOWER(metal) = ?', [$root]);
        }

        $products->whereHas('category', function (Builder $category) use ($paths, $aliases) {
            $category->where(function (Builder $matches) use ($paths, $aliases) {
                foreach ($paths as $path) {
                    $matches->orWhere('catalogue_path', $path)->orWhere('catalogue_path', 'like', $path.'/%');
                }
                $matches->orWhere(function (Builder $legacy) use ($aliases) {
                    $legacy->whereNull('catalogue_path')->where(function (Builder $category) use ($aliases) {
                        $category->whereIn('slug', $aliases)
                            ->orWhereHas('parent', fn (Builder $parent) => $parent->whereIn('slug', $aliases));
                    });
                });
            });
        });
    }
}
