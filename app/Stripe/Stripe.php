<?php

namespace App\Stripe;

use Illuminate\Http\Request;
use App\Stripe\Payment;
use Laravel\Cashier\Exceptions\IncompletePayment;

class Stripe
{
    public const SUBSCRIPTION_TYPE = 'default';
    public const SUSBCRIPTION_PRICE = 'default_price';
    public const M_FACTOR = 100;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public static function makePayment(
        Request $request,
        int $amount,
        $order_id): Payment {

        $payment = new Payment(false, '');

        try {
            $request->user()->charge(
                $amount * self::M_FACTOR,
                $request->paymentMethodId,
                [
                    'metadata' => ['order_id' => $order_id],
                    'return_url' => config('app.front_url'),
                ]
            );
        } catch (IncompletePayment $e) {
            $payment->requires_action = true;
            $payment->id = $e->payment->id;
        }

        return $payment;
    }

    public static function makeSubscription(
        Request $request,
        $order_id,
        string $stripe_product,
        string $product_price): Payment {

        $payment = new Payment(false, '');

        try {
            $request->user()->newSubscription(
                $stripe_product, $product_price
            )
            ->create(
                $request->paymentMethodId,
                [],
                [
                    'metadata' => ['order_id' => $order_id],
                    'return_url' => config('app.front_url'),
                ]
            );
        } catch (IncompletePayment $e) {
            $payment->requires_action = true;
            $payment->id = $e->payment->id;
        }

        return $payment;
    }
}
