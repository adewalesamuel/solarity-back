<?php

namespace Tests\Unit;

use App\Models\Order;
use App\Models\Product;
use App\Models\PromoCode;
use PHPUnit\Framework\TestCase;

class OrderTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_example(): void
    {
        $this->assertTrue(true);
    }

    public function test_promo_code_application(): void {
        $order = new Order();
        $promo_code = new PromoCode();
        $promo_code->reduction_rate = 10.00;

        $order->amount = 100.00;
        $order->applyPromoCode($promo_code);

        $this->assertEquals(90.00, $order->amount);
    }

    public function test_promo_code_with_decimal_application(): void {
        $order = new Order();
        $promo_code = new PromoCode();
        $promo_code->reduction_rate = 5.90;

        $order->amount = 120.55;
        $order->applyPromoCode($promo_code);

        $this->assertEquals(113.43755, $order->amount);
    }

    public function test_remove_first_deposit_amount(): void {
        $product = new Product();
        $product->first_deposit_amount = 100;

        $order = new Order();
        $order->amount = 110;

        $order->removeFirstDepositAmount($product);

        $this->assertEquals(10, $order->amount);
    }
}
