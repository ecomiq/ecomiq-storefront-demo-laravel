<?php

namespace App\Shop;

final class Format
{
    public static function variant(string $title, ?string $label): ?string
    {
        return $label === null || $label === '' || $label === $title ? null : $label;
    }

    public static function quantity(int|float $quantity): string
    {
        return floor($quantity) == $quantity ? (string) (int) $quantity : (string) $quantity;
    }

    public static function address(array $address): string
    {
        return self::join(', ', [$address['address1'] ?? null, $address['district'] ?? null, $address['province'] ?? null]);
    }

    public static function contact(array $cart): string
    {
        return self::join(' · ', [$cart['email'] ?? null, $cart['phone'] ?? null]);
    }

    public static function orNull(?string $value): ?string
    {
        return $value === null || $value === '' ? null : $value;
    }

    private static function join(string $separator, array $parts): string
    {
        return implode($separator, array_filter($parts, fn (?string $part): bool => $part !== null && $part !== ''));
    }
}
