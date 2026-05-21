<?php

namespace Tests\Unit;

use App\Solarity\PeriodType;
use App\Solarity\Solarity;
use PHPUnit\Framework\TestCase;

class SolarityClassTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    // public function test_example(): void
    // {
    //     $this->assertTrue(true);
    // }

    public function test_solarity_period_type_returns_values() {

        $this->assertEquals('full', PeriodType::FULL);
    }

    public function test_solarity_get_price_return_correct_price() {
        $this->assertEquals(Solarity::getPriceId('solarity-plus'), Solarity::STRIPE_SUBSCRIPTION_PRICE_ID);
        $this->assertEquals(Solarity::getPriceId('solarity-plus-proxice'), Solarity::STRIPE_PROXICE_SUBSCRIPTION_PRICE_ID);
    }

    public function test_solarity_getSolairtyPlusSlugByOrder_returns_correct_slug() {
        $this->assertEquals(Solarity::getSolairtyPlusSlugByOrder(2), 'solarity-plus-x2');
        $this->assertEquals(Solarity::getSolairtyPlusSlugByOrder(1), 'solarity-plus-x1');
        $this->assertEquals(Solarity::getSolairtyPlusSlugByOrder(3), 'solarity-plus-x3');
        $this->assertEquals(Solarity::getSolairtyPlusSlugByOrder(5), 'solarity-plus-x5');
        $this->assertEquals(Solarity::getSolairtyPlusSlugByOrder(11), 'solarity-plus-x10');
    }
}
