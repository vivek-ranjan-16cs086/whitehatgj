<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    public static function newArrivals()
    {
        return static::where('is_active', true)->with('category')->orderByDesc('id')->limit(8)->get();
    }

    protected $fillable = ['category_id', 'name', 'slug', 'sku', 'metal', 'purity', 'short_description', 'price', 'image_path', 'is_featured', 'is_active', 'sort_order', 'collection_slug', 'occasion', 'weight_grams', 'is_demo'];
    protected function casts(): array { return ['price' => 'decimal:2', 'weight_grams' => 'decimal:2', 'is_featured' => 'boolean', 'is_active' => 'boolean', 'is_demo' => 'boolean']; }
    public function category() { return $this->belongsTo(ProductCategory::class, 'category_id'); }

    public function catalogueSelection(): string
    {
        $path = $this->category?->catalogue_path ?? $this->category?->slug;

        return in_array($path, config('gopinath-alankar.catalogue_paths'), true) ? $path : 'jewellery';
    }

    public function catalogueUrl(bool $absolute = true): string
    {
        return route('gopinath-alankar.product', [
            'selection' => $this->catalogueSelection(),
            'product' => $this->slug,
        ], $absolute);
    }

    public function imageUrl(): ?string
    {
        if (!$this->image_path) {
            return null;
        }

        return asset(str_starts_with($this->image_path, 'assets/') ? $this->image_path : 'storage/'.$this->image_path);
    }
}
