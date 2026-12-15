<?php

namespace App\Http\Resources;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Model;

class StorefrontData
{
    public static function image(?string $path): ?string
    {
        return $path ? asset(str_starts_with($path, 'assets/') ? $path : 'storage/'.$path) : null;
    }

    public static function product(Product $product): array
    {
        return $product->only(['id', 'name', 'slug', 'sku', 'metal', 'purity', 'short_description',
            'price', 'weight_grams', 'collection_slug', 'occasion', 'is_featured']) + [
            'image_url' => $product->imageUrl(),
            'url' => $product->catalogueUrl(),
            'category' => $product->category?->is_active ? self::category($product->category) : null,
        ];
    }

    public static function category(ProductCategory $category): array
    {
        $data = $category->only(['id', 'parent_id', 'name', 'slug', 'catalogue_path']);
        $data['image_url'] = self::image($category->image_path);
        if ($category->relationLoaded('children')) {
            $data['children'] = $category->children->map(self::category(...));
        }

        return $data;
    }

    public static function offer(Model $offer): array
    {
        return $offer->only(['id', 'title', 'description', 'occasion', 'discount_type', 'discount_value',
            'starts_at', 'ends_at']) + ['image_url' => self::image($offer->image_path)];
    }

    public static function scheme(Model $scheme): array
    {
        return $scheme->only(['id', 'name', 'slug', 'summary', 'duration_months', 'monthly_amount',
            'due_day', 'company_benefit', 'terms']);
    }
}
