<?php

namespace Tests\Unit;

use App\Shop\Money;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    public function test_formats_soles_with_cents(): void
    {
        $this->assertSame("S/\u{a0}1,234.50", (new Money('PEN', 'PE'))->format(1234.5));
    }

    public function test_formats_colombian_pesos_without_cents(): void
    {
        $this->assertSame('$'."\u{a0}52.940", (new Money('COP', 'CO'))->format(52940));
    }

    public function test_formats_discounts_as_negative(): void
    {
        $this->assertSame("-S/\u{a0}15.80", (new Money('PEN', 'PE'))->format(-15.8));
    }
}
