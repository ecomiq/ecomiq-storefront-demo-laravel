<?php

namespace App\Ecomiq;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

final class Storefront
{
    public function __construct(
        private readonly string $baseUrl,
        public readonly string $store,
    ) {}

    public function settings(): array
    {
        return $this->send('GET', ['v1', 'settings']);
    }

    public function products(int $page, int $pageSize, string $search): array
    {
        $query = ['page' => $page, 'pageSize' => $pageSize];
        if ($search !== '') {
            $query['search'] = $search;
        }

        return $this->send('GET', ['v1', 'products'], query: $query);
    }

    public function product(string $slug): array
    {
        return $this->send('GET', ['v1', 'products', $slug]);
    }

    public function createCart(): array
    {
        return $this->send('POST', ['v1', 'carts'], json: (object) []);
    }

    public function cart(string $token): array
    {
        return $this->send('GET', ['v1', 'carts', $token]);
    }

    public function addItem(string $token, string $variantId, int $quantity): array
    {
        return $this->send('POST', ['v1', 'carts', $token, 'items'], json: [
            'variantId' => $variantId,
            'quantity' => $quantity,
        ]);
    }

    public function updateItem(string $token, string $itemId, int $quantity): array
    {
        return $this->send('PATCH', ['v1', 'carts', $token, 'items', $itemId], json: ['quantity' => $quantity]);
    }

    public function removeItem(string $token, string $itemId): void
    {
        $this->send('DELETE', ['v1', 'carts', $token, 'items', $itemId]);
    }

    public function updateBuyer(string $token, array $buyer): array
    {
        return $this->send('PATCH', ['v1', 'carts', $token, 'buyer'], json: $buyer);
    }

    public function updateShippingAddress(string $token, array $address): array
    {
        return $this->send('PATCH', ['v1', 'carts', $token, 'addresses'], json: ['shippingAddress' => $address]);
    }

    public function shippingOptions(string $token): array
    {
        return $this->send('GET', ['v1', 'carts', $token, 'shipping-options']);
    }

    public function setShippingMethod(string $token, array $method): array
    {
        return $this->send('PUT', ['v1', 'carts', $token, 'shipping-method'], json: $method);
    }

    public function checkout(string $token): array
    {
        return $this->send('GET', ['v1', 'carts', $token, 'checkout']);
    }

    public function placeOrder(string $token, string $paymentMethodCode): array
    {
        return $this->send('POST', ['v1', 'carts', $token, 'checkout'], json: ['paymentMethodCode' => $paymentMethodCode]);
    }

    public function orderStatus(string $statusToken): array
    {
        return $this->send('GET', ['v1', 'orders', 'status', $statusToken]);
    }

    public function departments(string $country): array
    {
        return $this->send('GET', ['v1', 'geo', 'departments'], query: ['countryCode' => $country]);
    }

    public function provinces(string $country, string $department): array
    {
        return $this->send('GET', ['v1', 'geo', 'provinces'], query: [
            'countryCode' => $country,
            'departmentCode' => $department,
        ]);
    }

    public function districts(string $country, string $province): array
    {
        return $this->send('GET', ['v1', 'geo', 'districts'], query: [
            'countryCode' => $country,
            'provinceCode' => $province,
        ]);
    }

    private function send(string $method, array $segments, array $query = [], array|object|null $json = null): array
    {
        $options = [];
        if ($query !== []) {
            $options['query'] = $query;
        }
        if ($json !== null) {
            $options['json'] = $json;
        }

        try {
            $response = Http::baseUrl($this->baseUrl)
                ->withHeaders(['x-Store-Domain' => $this->store])
                ->acceptJson()
                ->timeout(20)
                ->send($method, implode('/', array_map(rawurlencode(...), $segments)), $options);
        } catch (ConnectionException $exception) {
            throw new ApiError(null, message: $exception->getMessage(), previous: $exception);
        }

        if ($response->failed()) {
            $code = $response->json('code');

            throw new ApiError(
                $response->status(),
                is_string($code) ? $code : null,
                (array) $response->json('fieldErrors', []),
                trim($response->status().' '.($code ?? '-').' '.$response->json('detail', '')),
            );
        }

        return (array) $response->json();
    }
}
