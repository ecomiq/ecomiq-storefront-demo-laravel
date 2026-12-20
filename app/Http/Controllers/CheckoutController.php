<?php

namespace App\Http\Controllers;

use App\Ecomiq\ApiError;
use App\Shop\Format;
use App\Shop\Money;
use App\Shop\Shop;
use App\Shop\Summary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;

class CheckoutController extends Controller
{
    private const LOCATION = 'Elige la ubicación completa de la dirección.';

    public function details(): Response|RedirectResponse
    {
        $cart = $this->shop->openCart();
        if ($cart === null) {
            return redirect('/cart');
        }

        $address = $cart['shippingAddress'] ?? [];
        $saved = [
            'email' => $cart['email'] ?? '',
            'phone' => $cart['phone'] ?? '',
            'firstName' => $cart['firstName'] ?? '',
            'lastName' => $cart['lastName'] ?? '',
            'address1' => $address['address1'] ?? '',
            'address2' => $address['address2'] ?? '',
            'departmentCode' => $address['departmentCode'] ?? '',
            'provinceCode' => $address['provinceCode'] ?? '',
            'districtCode' => $address['districtCode'] ?? '',
        ];
        $form = [];
        foreach ($saved as $field => $value) {
            $form[$field] = (string) old($field, $value);
        }

        $country = $this->shop->store()['countryCode'];
        $areas = $this->areas($country, $form['departmentCode'], $form['provinceCode']);

        return $this->page('checkout.details', 'Datos de envío', [
            'summary' => Summary::from($cart, $this->shop->money($cart['currencyCode'])),
            'form' => $form,
            'labels' => self::areaLabels($country),
            'departments' => self::choices($areas['departments'], $form['departmentCode']),
            'provinces' => self::choices($areas['provinces'], $form['provinceCode']),
            'districts' => self::choices($areas['districts'], $form['districtCode']),
        ]);
    }

    public function saveDetails(Request $request): RedirectResponse
    {
        $cart = $this->shop->openCart();
        if ($cart === null) {
            return redirect('/cart');
        }

        $form = [];
        foreach (['email', 'phone', 'firstName', 'lastName', 'address1', 'address2', 'departmentCode', 'provinceCode', 'districtCode'] as $field) {
            $form[$field] = $request->string($field)->trim()->value();
        }

        $country = $this->shop->store()['countryCode'];
        $areas = $this->areas($country, $form['departmentCode'], $form['provinceCode']);
        $department = self::find($areas['departments'], $form['departmentCode']);
        $province = self::find($areas['provinces'], $form['provinceCode']);
        $district = self::find($areas['districts'], $form['districtCode']);
        if ($department === null || $province === null || ($areas['districts'] !== [] && $district === null)) {
            return redirect('/checkout')->withInput()->with('notice', self::LOCATION);
        }

        try {
            $this->api->updateBuyer($cart['token'], [
                'email' => $form['email'],
                'phone' => $form['phone'],
                'firstName' => $form['firstName'],
                'lastName' => $form['lastName'],
            ]);
            $this->api->updateShippingAddress($cart['token'], [
                'name' => $form['firstName'].' '.$form['lastName'],
                'phone' => $form['phone'],
                'address1' => $form['address1'],
                'address2' => Format::orNull($form['address2']),
                'department' => $department['name'],
                'departmentCode' => $department['code'],
                'province' => $province['name'],
                'provinceCode' => $province['code'],
                'district' => $district['name'] ?? null,
                'districtCode' => $district['code'] ?? null,
                'city' => $province['name'],
                'countryCode' => $country,
            ]);
        } catch (ApiError $error) {
            return $this->rejected($error, '/checkout')->withInput();
        }

        return redirect('/checkout/shipping');
    }

    public function shipping(): Response|RedirectResponse
    {
        $cart = $this->shop->openCart();
        if ($cart === null) {
            return redirect('/cart');
        }
        if (empty($cart['shippingAddress'])) {
            return redirect('/checkout');
        }

        $options = $this->api->shippingOptions($cart['token']);
        $groups = $options['groups'] ?? [];
        if ($groups === []) {
            return redirect('/checkout/payment');
        }

        $money = $this->shop->money($cart['currencyCode']);
        $choices = [];
        foreach ($groups as $index => $group) {
            $chosen = Arr::first(
                $cart['shippingMethods'] ?? [],
                fn (array $method): bool => ($method['sellerId'] ?? null) === ($group['sellerId'] ?? null)
                    && ($method['shippingProfileId'] ?? null) === ($group['shippingProfileId'] ?? null),
            );
            $chosenKey = $chosen === null ? null : self::rateKey($chosen);

            $rates = [];
            foreach ($group['rates'] ?? [] as $position => $rate) {
                $key = self::rateKey($rate);
                $price = $money->rate($rate['price'], $rate['discountedPrice'] ?? null);
                $rates[] = [
                    'key' => $key,
                    'name' => $rate['displayName'] ?? $rate['name'],
                    'detail' => self::rateDetail($rate),
                    'price' => $price['price'],
                    'original' => $price['original'],
                    'checked' => $chosenKey === null ? $position === 0 : $chosenKey === $key,
                ];
            }

            $choices[] = [
                'legend' => self::groupLegend($index, count($groups), $group['sellerName'] ?? null),
                'field' => "rate_{$index}",
                'rates' => $rates,
            ];
        }

        return $this->page('checkout.shipping', 'Envío', [
            'summary' => Summary::from($cart, $money),
            'contact' => Format::contact($cart),
            'address' => Format::address($cart['shippingAddress']),
            'groups' => $choices,
        ]);
    }

    public function saveShipping(Request $request): RedirectResponse
    {
        $cart = $this->shop->openCart();
        if ($cart === null) {
            return redirect('/cart');
        }

        $options = $this->api->shippingOptions($cart['token']);
        $selections = [];
        foreach ($options['groups'] ?? [] as $index => $group) {
            $key = $request->string("rate_{$index}")->value();
            $rate = Arr::first($group['rates'] ?? [], fn (array $rate): bool => self::rateKey($rate) === $key);
            if ($rate === null) {
                return redirect('/checkout/shipping')->with('notice', 'Elige un envío.');
            }

            $selections[] = [
                'sellerId' => $group['sellerId'] ?? null,
                'shippingProfileId' => $group['shippingProfileId'] ?? null,
                'shippingMethodId' => $rate['shippingMethodId'],
                'rateId' => $rate['rateId'] ?? null,
                'target' => $rate['target'],
                'targetId' => $rate['targetId'] ?? null,
                'serviceCode' => $rate['serviceCode'] ?? null,
            ];
        }

        try {
            foreach ($selections as $selection) {
                $this->api->setShippingMethod($cart['token'], $selection);
            }
        } catch (ApiError $error) {
            return $this->rejected($error, '/checkout/shipping');
        }

        return redirect('/checkout/payment');
    }

    public function payment(): Response|RedirectResponse
    {
        $cart = $this->shop->openCart();
        if ($cart === null) {
            return redirect('/cart');
        }
        if (empty($cart['shippingAddress'])) {
            return redirect('/checkout');
        }
        $needsShipping = in_array(true, array_column($cart['items'], 'requiresShipping'), true);
        if ($needsShipping && ($cart['shippingMethods'] ?? []) === []) {
            return redirect('/checkout/shipping');
        }

        $checkout = $this->api->checkout($cart['token']);
        $cart = $checkout['cart'];
        $money = $this->shop->money($cart['currencyCode']);

        $methods = [];
        foreach ($checkout['paymentMethods']['methods'] ?? [] as $method) {
            if (! $method['isActive'] || ($method['checkoutMode'] ?? null) === 'embedded') {
                continue;
            }
            $methods[] = [
                'code' => $method['code'],
                'name' => $method['name'],
                'description' => Format::orNull($method['description'] ?? null),
            ];
        }

        return $this->page('checkout.payment', 'Pago', [
            'summary' => Summary::from($cart, $money),
            'contact' => Format::contact($cart),
            'address' => Format::address($cart['shippingAddress'] ?? []),
            'shipping' => self::shippingLine($money, $cart),
            'methods' => $methods,
        ]);
    }

    public function placeOrder(Request $request): RedirectResponse
    {
        $cart = $this->shop->openCart();
        if ($cart === null) {
            return redirect('/cart');
        }

        try {
            $order = $this->api->placeOrder($cart['token'], $request->string('paymentMethodCode')->value());
        } catch (ApiError $error) {
            return $this->rejected($error, '/checkout/payment');
        }

        $payment = $order['payment'] ?? null;
        $redirectUrl = ($payment['actionKind'] ?? null) === 'redirect' ? ($payment['action']['url'] ?? null) : null;
        $response = $redirectUrl === null
            ? redirect('/orders/'.$order['statusToken'])
            : redirect()->away($redirectUrl);

        return $response->withoutCookie(Shop::CART_COOKIE);
    }

    private function areas(string $country, string $departmentCode, string $provinceCode): array
    {
        $departments = $this->api->departments($country);
        $provinces = self::find($departments, $departmentCode) === null ? [] : $this->api->provinces($country, $departmentCode);
        $districts = self::find($provinces, $provinceCode) === null ? [] : $this->api->districts($country, $provinceCode);

        return ['departments' => $departments, 'provinces' => $provinces, 'districts' => $districts];
    }

    private static function find(array $areas, string $code): ?array
    {
        return Arr::first($areas, fn (array $area): bool => $area['code'] === $code);
    }

    private static function choices(array $areas, string $selected): array
    {
        return array_map(fn (array $area): array => [
            'code' => $area['code'],
            'name' => $area['name'],
            'selected' => $area['code'] === $selected,
        ], $areas);
    }

    private static function areaLabels(string $country): array
    {
        return match ($country) {
            'PE' => ['level1' => 'Departamento', 'level2' => 'Provincia', 'level3' => 'Distrito'],
            'CO' => ['level1' => 'Departamento', 'level2' => 'Municipio', 'level3' => 'Localidad'],
            default => ['level1' => 'Región', 'level2' => 'Ciudad', 'level3' => 'Distrito'],
        };
    }

    private static function rateKey(array $rate): string
    {
        return implode('|', [
            $rate['shippingMethodId'],
            $rate['rateId'] ?? '',
            $rate['target'],
            $rate['targetId'] ?? '',
            $rate['serviceCode'] ?? '',
        ]);
    }

    private static function rateDetail(array $rate): ?string
    {
        $description = Format::orNull($rate['description'] ?? null);
        if ($description !== null) {
            return $description;
        }

        return match ($days = $rate['estimatedDeliveryDays'] ?? null) {
            null => null,
            1 => 'Entrega en 1 día',
            default => "Entrega en {$days} días",
        };
    }

    private static function groupLegend(int $index, int $count, ?string $seller): string
    {
        if ($count === 1) {
            return 'Envío';
        }

        $legend = 'Envío '.($index + 1)." de {$count}";
        $seller = Format::orNull($seller);

        return $seller === null ? $legend : "{$legend} · {$seller}";
    }

    private static function shippingLine(Money $money, array $cart): ?string
    {
        $methods = $cart['shippingMethods'] ?? [];
        if ($methods === []) {
            return null;
        }

        $price = $money->orFree($cart['totals']['shippingTotal']);
        $names = array_filter(array_column($methods, 'name'), fn (?string $name): bool => $name !== null && $name !== '');

        return $names === [] ? $price : implode(', ', $names)." · {$price}";
    }
}
