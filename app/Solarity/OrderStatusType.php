<?php

namespace App\Solarity;

class OrderStatusType
{
    const PENDING = 'pending';
    const VALIDATED = 'validated';
    const IN_DELIVERY = 'in-delivery';
    const REJECTED = 'rejected';
    const CANCELED = 'cancelled';
    const DELIVERED = 'delivered';
    const RETURNED = 'returned';
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
}
