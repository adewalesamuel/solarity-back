<?php

namespace App\Stripe;

class PaymentStatus
{
    const REQUIRES_ACTION = 'requires_action';
    const REQUIRES_CONFIRMATION = 'requires_confirmation';
    const REQUIRES_PAYMENT_METHOD = 'requires_payment_method';
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
}
