<?php

namespace Tests\Unit;

use App\Models\Product;
use PHPUnit\Framework\TestCase;

class ProductPricingTest extends TestCase
{
    public function test_it_applies_discount_before_tax_for_the_full_quantity(): void
    {
        $product = new Product([
            'sell_price' => 100000,
            'discount_percent' => 10,
            'tax_percent' => 11,
        ]);

        $breakdown = $product->priceBreakdownForQuantity(2);

        $this->assertSame(200000.0, $breakdown['subtotal_amount']);
        $this->assertSame(20000.0, $breakdown['discount_amount']);
        $this->assertSame(19800.0, $breakdown['tax_amount']);
        $this->assertSame(199800.0, $breakdown['line_total']);
    }

    public function test_it_rounds_discount_and_tax_to_whole_rupiah(): void
    {
        $product = new Product([
            'sell_price' => 101,
            'discount_percent' => 12.5,
            'tax_percent' => 11,
        ]);

        $breakdown = $product->priceBreakdownForQuantity(1);

        $this->assertSame(13.0, $breakdown['discount_amount']);
        $this->assertSame(10.0, $breakdown['tax_amount']);
        $this->assertSame(98.0, $breakdown['line_total']);
    }

    public function test_it_keeps_existing_pricing_when_discount_and_tax_are_zero(): void
    {
        $product = new Product([
            'sell_price' => 6500,
            'discount_percent' => 0,
            'tax_percent' => 0,
        ]);

        $breakdown = $product->priceBreakdownForQuantity(3);

        $this->assertSame(19500.0, $breakdown['subtotal_amount']);
        $this->assertSame(0.0, $breakdown['discount_amount']);
        $this->assertSame(0.0, $breakdown['tax_amount']);
        $this->assertSame(19500.0, $breakdown['line_total']);
    }
}
