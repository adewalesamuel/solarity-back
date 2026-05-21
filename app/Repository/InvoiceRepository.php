<?php

namespace App\Repository;

use App\Models\Invoice;

class InvoiceRepository
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public static function store($validated): Invoice {
        $invoice = new Invoice;

        $invoice->number = $validated['number'] ?? null;
		$invoice->subject = $validated['subject'] ?? null;
		$invoice->date = $validated['date'] ?? null;
		$invoice->footer = $validated['footer'] ?? null;
		$invoice->order_id = $validated['order_id'] ?? null;

        $invoice->save();

        return $invoice;
    }
}
