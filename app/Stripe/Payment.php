<?php

namespace App\Stripe;

class Payment
{
    public string $id;
    public string $status;
    public string $client_secret;
    public bool $requires_action;
    /**
     * Create a new class instance.
     */
    public function __construct(bool $requires_action, string $client_secret)
    {
        $this->requires_action = $requires_action;
        $this->client_secret = $client_secret;
    }
}
