<?php

namespace App\Http\Controllers;

use App\Ecomiq\ApiError;
use App\Shop\Format;
use App\Shop\Shop;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Throwable;

class OrderController extends Controller
{
    private const TITLES = [
        'confirmed' => 'Pedido confirmado',
        'shipped' => 'Pedido enviado',
        'outForDelivery' => 'En reparto',
        'delivered' => 'Pedido entregado',
        'cancelled' => 'Pedido cancelado',
    ];

    private const PROGRESS = [
        'confirmed' => 'Confirmado',
        'shipped' => 'Enviado',
        'outForDelivery' => 'En reparto',
        'delivered' => 'Entregado',
    ];

    public function show(string $token): Response
    {
        if (! Shop::isToken($token)) {
            return $this->notFound();
        }

        try {
            $status = $this->api->orderStatus($token);
        } catch (ApiError $error) {
            if ($error->status === 404) {
                return $this->notFound();
            }

            throw $error;
        }

        $timeZone = $this->shop->store()['timeZone'];
        $order = $status['order'];
        $money = $this->shop->money($order['currencyCode']);
        $due = $status['balanceDue'] > 0 ? $money->format($status['balanceDue']) : null;

        return $this->page('order', "Pedido {$order['orderNumber']}", [
            'token' => $token,
            'number' => $order['orderNumber'],
            'title' => self::TITLES[$status['step']] ?? 'Pedido recibido',
            'date' => self::longDate($order['orderDate'] ?? null, $timeZone),
            'progress' => self::progress($status['step']),
            'due' => $due,
            'instructions' => self::instructions($status, $timeZone),
            'lines' => array_map(fn (array $item): array => [
                'url' => isset($item['productHandle']) ? '/products/'.$item['productHandle'] : null,
                'image' => $item['thumbnail'] ?? null,
                'title' => $item['title'],
                'variant' => Format::variant($item['title'], $item['variantTitle'] ?? null),
                'quantity' => Format::quantity($item['quantity']),
                'total' => $money->format($item['unitPrice'] * $item['quantity']),
            ], $order['items'] ?? []),
            'shipTo' => self::shipTo($order),
            'subtotal' => $money->format($order['subTotal']),
            'shipping' => $money->orFree($order['shipping']),
            'discount' => $money->discount($order['discount']),
            'tax' => $money->tax($order['tax'] ?? 0),
            'total' => $money->format($order['total']),
        ]);
    }

    public function paymentReturn(string $token): RedirectResponse
    {
        return redirect(Shop::isToken($token) ? "/orders/{$token}" : '/')
            ->header('Cache-Control', 'private, no-store');
    }

    private function notFound(): Response
    {
        return $this->message('Pedido no encontrado', 'No encontramos este pedido', 'Revisa el enlace del correo de tu pedido.', 404);
    }

    private static function progress(string $step): array
    {
        if ($step === 'cancelled') {
            return [];
        }

        $reached = array_search($step, array_keys(self::PROGRESS), true);
        $steps = [];
        foreach (array_values(self::PROGRESS) as $index => $label) {
            $steps[] = [
                'label' => $label,
                'done' => $reached !== false && $index <= $reached,
                'current' => $reached === $index,
            ];
        }

        return $steps;
    }

    private static function shipTo(array $order): ?array
    {
        $address = $order['shippingAddress'] ?? null;
        if ($address === null) {
            return null;
        }

        return [
            'name' => $address['name'] ?? '',
            'address' => Format::orNull($order['shippingAddressSummary'] ?? null) ?? Format::address($address),
        ];
    }

    private static function instructions(array $status, string $timeZone): ?array
    {
        if ($status['balanceDue'] <= 0) {
            return null;
        }

        $methods = $status['paymentMethods'] ?? [];
        $pending = $status['pendingPayment'] ?? null;
        if ($pending !== null) {
            $method = Arr::first($methods, fn (array $method): bool => $method['code'] === ($pending['paymentMethodCode'] ?? null));
            $expires = $pending['expiresAt'] ?? null;

            return [
                'method' => $method['name'] ?? 'Pago pendiente',
                'description' => Format::orNull($method['description'] ?? null),
                'accounts' => [],
                'phone' => null,
                'holder' => null,
                'code' => $pending['voucherCode'] ?? null,
                'qr' => $pending['qrImageUrl'] ?? null,
                'link' => $pending['actionUrl'] ?? null,
                'expires' => $expires === null ? null : (self::longDate($expires, $timeZone) ?? $expires),
            ];
        }

        $payment = Arr::last($status['order']['payments'] ?? [], fn (array $payment): bool => $payment['paymentStatus'] === 'pending');
        $code = $payment['paymentCode'] ?? null;
        $method = $code === null ? null : Arr::first($methods, fn (array $method): bool => $method['code'] === $code);
        if ($method === null) {
            return null;
        }

        return [
            'method' => $method['name'],
            'description' => Format::orNull($method['description'] ?? null),
            'accounts' => array_map(self::accountLine(...), $method['bankAccounts'] ?? []),
            'phone' => $method['phoneNumber'] ?? null,
            'holder' => $method['accountHolder'] ?? null,
            'code' => null,
            'qr' => $method['qrImageUrl'] ?? null,
            'link' => null,
            'expires' => null,
        ];
    }

    private static function accountLine(array $account): string
    {
        $kind = match ($account['accountType'] ?? null) {
            'savings' => 'Cuenta de ahorros',
            'checking' => 'Cuenta corriente',
            default => 'Cuenta',
        };
        $line = "{$account['bankName']} · {$kind} {$account['accountNumber']} · {$account['accountHolder']}";
        if (isset($account['interbankAccountNumber'])) {
            $line .= " · CCI {$account['interbankAccountNumber']}";
        }

        return $line;
    }

    private static function longDate(?string $value, string $timeZone): ?string
    {
        if ($value === null) {
            return null;
        }

        try {
            $date = CarbonImmutable::parse($value)->setTimezone($timeZone);
        } catch (Throwable) {
            return null;
        }

        return $date->locale('es')->translatedFormat('j \d\e F \d\e Y, H:i');
    }
}
