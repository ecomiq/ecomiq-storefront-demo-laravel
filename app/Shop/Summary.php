<?php

namespace App\Shop;

final class Summary
{
    public static function from(array $cart, Money $money): array
    {
        $totals = $cart['totals'];

        return [
            'lines' => array_map(fn (array $item): array => [
                'image' => $item['thumbnail'] ?? null,
                'quantity' => $item['quantity'],
                'title' => $item['title'],
                'variant' => Format::variant($item['title'], $item['variantLabel'] ?? null),
                'total' => $money->format($item['unitPrice'] * $item['quantity']),
            ], $cart['items']),
            'subtotal' => $money->format($totals['subtotal']),
            'shipping' => ($cart['shippingMethods'] ?? []) === [] ? 'Por calcular' : $money->orFree($totals['shippingTotal']),
            'discount' => $money->discount($totals['discountTotal']),
            'tax' => $money->tax($totals['taxTotal'] ?? 0),
            'total' => $money->format($totals['total']),
            'currency' => $cart['currencyCode'],
        ];
    }
}
