<?php

namespace App\Http\Controllers;

use App\Ecomiq\ApiError;
use App\Shop\BuyerMessage;
use App\Shop\Format;
use App\Shop\Summary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CartController extends Controller
{
    public function show(): Response
    {
        $cart = $this->shop->openCart();
        if ($cart === null) {
            return $this->page('cart', 'Carrito', ['lines' => []]);
        }

        $money = $this->shop->money($cart['currencyCode']);
        $lines = array_map(fn (array $item): array => [
            'id' => $item['id'],
            'url' => isset($item['productHandle']) ? '/products/'.$item['productHandle'] : '/',
            'title' => $item['title'],
            'variant' => Format::variant($item['title'], $item['variantLabel'] ?? null),
            'image' => $item['thumbnail'] ?? null,
            'unitPrice' => $money->format($item['unitPrice']),
            'quantity' => $item['quantity'],
            'less' => max(0, $item['quantity'] - 1),
            'more' => $item['quantity'] + 1,
            'total' => $money->format($item['unitPrice'] * $item['quantity']),
        ], $cart['items']);
        $totals = $cart['totals'];

        return $this->page('cart', 'Carrito', [
            'count' => (int) array_sum(array_column($cart['items'], 'quantity')),
            'lines' => $lines,
            'subtotal' => $money->format($totals['subtotal']),
            'discount' => $money->discount(Summary::itemsDiscount($totals)),
            'shipping' => ($cart['shippingMethods'] ?? []) === [] ? null : $money->orFree($totals['shippingTotal']),
            'shippingPromotions' => Summary::shippingPromotions($cart, $money),
            'tax' => $money->tax($totals['taxTotal'] ?? 0),
            'total' => $money->format($totals['total']),
        ]);
    }

    public function add(Request $request): RedirectResponse
    {
        $token = $this->shop->cartToken() ?? $this->api->createCart()['token'];

        try {
            $token = $this->addItem($token, $request->string('variantId')->value(), $request->integer('quantity', 1));
        } catch (ApiError $error) {
            if (! $error->isRejection()) {
                throw $error;
            }

            return redirect('/products/'.rawurlencode($request->string('slug')->value()))
                ->with('notice', BuyerMessage::from($error))
                ->withCookie($this->shop->cartCookie($token));
        }

        return redirect($request->boolean('buy') ? '/checkout' : '/cart')
            ->withCookie($this->shop->cartCookie($token));
    }

    public function update(Request $request, string $item): RedirectResponse
    {
        $token = $this->shop->cartToken();
        if ($token !== null) {
            try {
                $this->api->updateItem($token, $item, $request->integer('quantity'));
            } catch (ApiError $error) {
                return $this->rejected($error, '/cart');
            }
        }

        return redirect('/cart');
    }

    public function remove(string $item): RedirectResponse
    {
        $token = $this->shop->cartToken();
        if ($token !== null) {
            try {
                $this->api->removeItem($token, $item);
            } catch (ApiError $error) {
                return $this->rejected($error, '/cart');
            }
        }

        return redirect('/cart');
    }

    private function addItem(string $token, string $variantId, int $quantity): string
    {
        try {
            $this->api->addItem($token, $variantId, $quantity);

            return $token;
        } catch (ApiError $error) {
            if (! $error->isCartGone()) {
                throw $error;
            }
        }

        $token = $this->api->createCart()['token'];
        $this->api->addItem($token, $variantId, $quantity);

        return $token;
    }
}
