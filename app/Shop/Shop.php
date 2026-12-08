<?php

namespace App\Shop;

use App\Ecomiq\ApiError;
use App\Ecomiq\Storefront;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Cookie;

final class Shop
{
    public const CART_COOKIE = 'ecomiq_cart';

    private ?array $store = null;

    private ?array $cart = null;

    private bool $cartLoaded = false;

    public function __construct(
        private readonly Storefront $api,
        private readonly Request $request,
    ) {}

    public function store(): array
    {
        return $this->store ??= Cache::remember(
            "ecomiq.{$this->api->store}.store",
            now()->addMinutes(5),
            fn (): array => $this->api->settings()['store'],
        );
    }

    public function money(string $currency): Money
    {
        return new Money($currency, $this->store()['countryCode']);
    }

    public function cartToken(): ?string
    {
        $token = $this->request->cookie(self::CART_COOKIE);

        return is_string($token) && self::isToken($token) ? $token : null;
    }

    public function cart(): ?array
    {
        if (! $this->cartLoaded) {
            $this->cart = $this->loadCart();
            $this->cartLoaded = true;
        }

        return $this->cart;
    }

    public function openCart(): ?array
    {
        $cart = $this->cart();

        return $cart !== null && $cart['items'] !== [] ? $cart : null;
    }

    public function cartCookie(string $token): Cookie
    {
        return cookie(self::CART_COOKIE, $token, 60 * 24 * 30, '/', null, $this->request->isSecure(), true, false, 'lax');
    }

    public function layout(string $title): array
    {
        return [
            'storeName' => $this->store()['name'],
            'title' => $title,
            'cartCount' => (int) array_sum(array_column($this->cart()['items'] ?? [], 'quantity')),
            'year' => now()->year,
        ];
    }

    public static function fallbackLayout(): array
    {
        return ['storeName' => 'Tienda', 'title' => 'Algo salió mal', 'cartCount' => 0, 'year' => now()->year];
    }

    public static function isToken(string $value): bool
    {
        return preg_match('/^[A-Za-z0-9_-]+$/', $value) === 1;
    }

    private function loadCart(): ?array
    {
        $token = $this->cartToken();
        if ($token === null) {
            return null;
        }

        try {
            $cart = $this->api->cart($token);
        } catch (ApiError $error) {
            if ($error->isCartGone()) {
                return null;
            }

            throw $error;
        }

        return in_array($cart['status'] ?? null, ['inProgress', 'abandoned'], true) ? $cart : null;
    }
}
