<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ShippingPromotionTest extends TestCase
{
    private const PROMOTION = "<dd class=\"totals-promotion\"><span>Envío gratis</span><span>-S/\u{a0}15.00</span></dd>";

    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        Http::fake([
            'storefront.test/v1/settings' => Http::response([
                'store' => ['name' => 'Demo', 'currency' => 'PEN', 'countryCode' => 'PE', 'timeZone' => 'America/Lima'],
            ]),
            'storefront.test/v1/carts/cart-1/shipping-options' => Http::response([
                'groups' => [[
                    'sellerId' => null,
                    'shippingProfileId' => null,
                    'sellerName' => null,
                    'rates' => [
                        ['shippingMethodId' => 'standard', 'name' => 'Estándar', 'target' => 'automatic', 'price' => 15, 'discountedPrice' => 0, 'estimatedDeliveryDays' => 3],
                        ['shippingMethodId' => 'express', 'name' => 'Express', 'target' => 'automatic', 'price' => 25, 'discountedPrice' => 10, 'estimatedDeliveryDays' => 1],
                        ['shippingMethodId' => 'pickup', 'name' => 'Recojo en tienda', 'target' => 'automatic', 'price' => 0],
                    ],
                ]],
            ]),
            'storefront.test/v1/carts/cart-1' => Http::response([
                'token' => 'cart-1',
                'status' => 'inProgress',
                'currencyCode' => 'PEN',
                'email' => 'ana@example.com',
                'shippingAddress' => ['address1' => 'Av. Larco 123', 'district' => 'Miraflores', 'province' => 'Lima'],
                'items' => [[
                    'id' => 'line-1',
                    'productHandle' => 'reloj-minimalista',
                    'title' => 'Reloj minimalista',
                    'variantLabel' => null,
                    'thumbnail' => null,
                    'quantity' => 1,
                    'unitPrice' => 154,
                    'requiresShipping' => true,
                ]],
                'shippingMethods' => [[
                    'name' => 'Estándar',
                    'sellerId' => null,
                    'shippingProfileId' => null,
                    'shippingMethodId' => 'standard',
                    'rateId' => null,
                    'target' => 'automatic',
                    'targetId' => null,
                    'serviceCode' => null,
                ]],
                'promotions' => [['name' => 'Envío gratis', 'code' => null, 'amount' => 15, 'target' => 'shipping']],
                'totals' => ['subtotal' => 154, 'discountTotal' => 15, 'shippingOriginalTotal' => 15, 'shippingTotal' => 0, 'taxTotal' => 0, 'warrantyTotal' => 0, 'total' => 154],
            ]),
        ]);
    }

    public function test_strikes_the_shipping_prices_lowered_by_a_promotion(): void
    {
        $this->withCookie('ecomiq_cart', 'cart-1')
            ->get('/checkout/shipping')
            ->assertOk()
            ->assertSee("<span class=\"choice-price\"><s>S/\u{a0}15.00</s>Gratis</span>", false)
            ->assertSee("<span class=\"choice-price\"><s>S/\u{a0}25.00</s>S/\u{a0}10.00</span>", false)
            ->assertSee('<span class="choice-price">Gratis</span>', false)
            ->assertSee(self::PROMOTION, false)
            ->assertDontSee('Descuentos');
    }

    public function test_lists_the_shipping_promotion_under_shipping_in_the_cart(): void
    {
        $this->withCookie('ecomiq_cart', 'cart-1')
            ->get('/cart')
            ->assertOk()
            ->assertSee(self::PROMOTION, false)
            ->assertDontSee('Descuentos');
    }
}
