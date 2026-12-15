<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $sku = 'GA-DEMO-'.$this->faker->unique()->bothify('??####');
        $name = $this->faker->randomElement(['Floral', 'Lotus', 'Filigree', 'Classic', 'Sculpted', 'Engraved']).' Gold Jewellery';

        return [
            'name' => $name,
            'slug' => Str::slug($name.' '.$sku),
            'sku' => $sku,
            'metal' => 'gold',
            'purity' => '22K',
            'short_description' => 'An illustrative jewellery design for exploring the Gopinath Alankar catalogue.',
            'price' => $this->faker->numberBetween(90, 1800) * 100,
            'weight_grams' => $this->faker->randomFloat(2, 2, 32),
            'occasion' => $this->faker->randomElement(['Everyday', 'Bridal', 'Festive', 'Gifting']),
            'is_demo' => true,
            'is_active' => true,
        ];
    }
}
