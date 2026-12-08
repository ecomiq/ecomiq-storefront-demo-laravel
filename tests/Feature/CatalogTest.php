<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    public function test_lists_the_products_of_the_store(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'storefront.test/v1/settings' => Http::response([
                'store' => ['name' => 'Demo', 'currency' => 'PEN', 'countryCode' => 'PE', 'timeZone' => 'America/Lima'],
            ]),
            'storefront.test/v1/products*' => Http::response([
                'products' => [[
                    'name' => 'Reloj minimalista',
                    'slug' => 'reloj-minimalista',
                    'brand' => 'Ecomiq Basics',
                    'imageUrl' => null,
                    'price' => 154,
                    'compareAtPrice' => null,
                    'isAvailable' => true,
                ]],
                'totalCount' => 1,
                'totalPages' => 1,
            ]),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Reloj minimalista')
            ->assertSee('href="/products/reloj-minimalista"', false)
            ->assertSee("S/\u{a0}154.00", false);

        Http::assertSent(fn (Request $request): bool => $request->hasHeader('x-Store-Domain', 'demo')
            && str_starts_with($request->url(), 'https://storefront.test/v1/products?page=1&pageSize=24'));
    }

    public function test_shows_a_friendly_page_when_the_api_fails(): void
    {
        Http::preventStrayRequests();
        Http::fake(['storefront.test/*' => Http::response(['code' => 'Common.Unexpected'], 500)]);

        $this->get('/')
            ->assertStatus(502)
            ->assertSee('No pudimos cargar la tienda.');
    }
}
