<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\CatalogueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('hero-swiper')
            ->assertSee('Gopinath Alankar');
    }

    public function test_the_gopinath_alankar_newsletter_uses_local_subscription_storage(): void
    {
        $this->from(route('home'))
            ->post(route('newsletter.subscribe'), ['email' => 'reader@example.com'])
            ->assertRedirect(route('home'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'reader@example.com',
            'is_active' => true,
        ]);
    }

    public function test_the_bala_menu_opens_a_local_catalogue_with_local_design_details(): void
    {
        $this->seed(CatalogueSeeder::class);
        $catalogue = route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-bangles/bala-bangles']);
        $product = Product::where('sku', 'BALA0807 S322')->firstOrFail();
        $design = $product->catalogueUrl();
        $this->assertSame('/gold/gold-bangles/bala-bangles', parse_url($catalogue, PHP_URL_PATH));
        $this->assertSame('/gold/gold-bangles/bala-bangles/design/bala0807', parse_url($design, PHP_URL_PATH));

        $this->get('/')->assertOk()
            ->assertSee('href="'.$catalogue.'"', false)
            ->assertDontSee('href="https://www.'.strtolower('Arundhati').'jewellers.com/', false);
        $this->get($catalogue)->assertOk()->assertSee('Bala Bangles')->assertSee('href="'.$design.'"', false);
        $this->get($design)->assertOk()->assertSee('BALA0807 S322');
        $this->get(route('gopinath-alankar.design', 'bala0807'))->assertRedirect($design);
        $this->get('/gopinath-alankar/catalogue/gold/gold-bangles/bala-bangles?purity=22K')
            ->assertStatus(301)->assertRedirect($catalogue.'?purity=22K');
        $this->get('/gopinath-alankar/catalogue/gold/gold-bangles/bala-bangles/design/bala0807')
            ->assertStatus(301)->assertRedirect($design);
        $this->artisan('catalogue:url', ['product' => $product->sku, '--relative' => true])
            ->expectsOutput($product->catalogueUrl(false))->assertSuccessful();
    }

    public function test_demo_seeding_is_repeatable_and_catalogue_filters_compose(): void
    {
        $this->seed(CatalogueSeeder::class);
        $count = Product::count();
        $this->seed(CatalogueSeeder::class);
        $this->assertDatabaseCount('products', $count);

        $url = route('gopinath-alankar.catalogue', ['selection' => 'gold/gold-bangles/bala-bangles']);
        $this->get($url.'?metal=gold&purity=22K&min_price=1&sort=price-high')->assertOk()
            ->assertViewHas('products', function ($products) {
                $rows = $products->getCollection();

                return $rows->isNotEmpty()
                    && $rows->every(fn (Product $product) => $product->catalogueSelection() === 'gold/gold-bangles/bala-bangles'
                        && $product->metal === 'gold' && $product->purity === '22K' && $product->price >= 1)
                    && $rows->pluck('price')->values()->all() === $rows->sortByDesc('price')->pluck('price')->values()->all();
            });
    }
}
