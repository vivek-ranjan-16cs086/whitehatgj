<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CatalogueSeeder extends Seeder
{
    public function run(): void
    {
        $paths = collect(config('gopinath-alankar.catalogue_paths'));
        $collections = $paths->filter(fn (string $path) => str_ends_with($path, '-collection'))->values();
        $categories = $paths->reject(fn (string $path) => $path === 'jewellery' || $collections->contains($path))
            ->sortBy(fn (string $path) => substr_count($path, '/'));

        DB::transaction(function () use ($categories, $collections) {
            foreach ($categories as $path) {
                $parentPath = str_contains($path, '/') ? Str::beforeLast($path, '/') : null;
                $parent = $parentPath ? ProductCategory::where('catalogue_path', $parentPath)->first() : null;
                $category = ProductCategory::firstOrCreate(['catalogue_path' => $path], [
                    'parent_id' => $parent?->id,
                    'name' => Str::headline(Str::afterLast($path, '/')),
                    'slug' => 'ga-'.Str::slug(str_replace('/', ' ', $path)),
                ]);

                if ($categories->contains(fn (string $candidate) => str_starts_with($candidate, $path.'/'))) {
                    continue;
                }

                $metal = match (Str::before($path, '/')) {
                    'diamond' => 'diamond',
                    'silver' => 'silver',
                    default => 'gold',
                };
                $designType = $this->designType($path);
                $label = $category->name;
                if (!Str::contains($label, $designType, ignoreCase: true) && $designType !== 'Jewellery') {
                    $label .= ' '.$designType;
                }

                foreach (['Classic', 'Filigree', 'Lotus', 'Engraved', 'Heritage', 'Contemporary'] as $index => $style) {
                    $number = $index + 1;
                    $sku = 'GA-DEMO-'.strtoupper(substr(sha1($path), 0, 8)).'-'.$number;
                    $name = $style.' '.$label;
                    $attributes = Product::factory()->make([
                        'category_id' => $category->id,
                        'name' => $name,
                        'sku' => $sku,
                        'slug' => Str::slug($name.' '.$sku),
                        'metal' => $metal,
                        'purity' => match ($metal) {
                            'gold' => $number % 3 === 0 ? '18K' : '22K',
                            'diamond' => $number % 3 === 0 ? '14K' : '18K',
                            default => '925',
                        },
                        'price' => $metal === 'silver' ? fake()->numberBetween(18, 180) * 100 : fake()->numberBetween(145, 2300) * 100,
                        'collection_slug' => $collections[$index % $collections->count()],
                        'image_path' => $this->photo($designType, $metal),
                        'is_featured' => $index === 0,
                        'sort_order' => $index,
                    ])->getAttributes();
                    Product::firstOrCreate(['sku' => $sku], $attributes);
                }
            }

            foreach (config('gopinath-alankar.bala_designs') as $slug => $design) {
                $category = ProductCategory::where('catalogue_path', 'gold/gold-bangles/bala-bangles')->firstOrFail();
                $attributes = Product::factory()->make([
                    'category_id' => $category->id,
                    'name' => $design['name'],
                    'slug' => $slug,
                    'sku' => $design['sku'],
                    'image_path' => 'assets/gopinath-alankar/'.$design['photo'],
                    'collection_slug' => 'arka-collection',
                    'price' => null,
                    'is_featured' => true,
                ])->getAttributes();
                Product::firstOrCreate(['sku' => $design['sku']], $attributes);
            }
        });
    }

    private function designType(string $path): string
    {
        foreach (['Bangle', 'Bracelet', 'Chain', 'Earring', 'Mangalsutra', 'Necklace', 'Ring', 'Coin', 'Nosepin', 'Pendant'] as $type) {
            if (str_contains(strtolower($path), strtolower($type))) {
                return $type;
            }
        }

        return 'Jewellery';
    }

    private function photo(string $type, string $metal): string
    {
        $filename = match ($metal) {
            'silver' => 'brand-silver.webp',
            'diamond' => match ($type) {
                'Bangle' => 'd-bangle-catg.webp',
                'Bracelet' => 'd-bracelet-catg.webp',
                'Chain', 'Pendant' => 'd-pendent-catg.webp',
                'Earring' => 'd-earing-catg.webp',
                'Mangalsutra' => 'd-mangalsutra-catg.webp',
                'Necklace' => 'd-necklace-catg.webp',
                'Nosepin' => 'd-nosepin-catg.webp',
                'Ring' => 'd-ring-catg.webp',
                default => 'brand-diamond.webp',
            },
            default => match ($type) {
                'Bangle' => 'bangle.webp',
                'Bracelet' => 'bracelet.jpg',
                'Chain' => 'chain.webp',
                'Earring' => 'earring.webp',
                'Mangalsutra' => 'mangalsutra.webp',
                'Necklace' => 'necklace.webp',
                'Ring' => 'ring.webp',
                default => 'brand-gold.webp',
            },
        };

        return 'assets/gopinath-alankar/'.$filename;
    }
}
