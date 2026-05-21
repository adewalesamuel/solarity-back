<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Invoice;
use App\Http\Auth;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Repository\InvoiceRepository;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$invoices = Invoice::with([
            'order',
            'order.product',
            'order.user',
            'order.products'])
            ->orderBy('created_at', 'desc');

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $invoices = $invoices->get();
        } else {
            $invoices = $invoices->paginate();
        }

        $data = [
            'success' => true,
            'invoices' => $invoices
        ];

        return response()->json($data);
    }

    public function user_order_index(Request $request)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
        $order_id_list = $auth_user->orders()->pluck('id')->toArray();

    	$invoices = Invoice::with(['order', 'order.product'])
        ->whereIn('order_id', $order_id_list)
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $invoices = $invoices->get();
        } else {
            $invoices = $invoices->paginate();
        }

        $data = [
            'success' => true,
            'invoices' => $invoices
        ];

        return response()->json($data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreInvoiceRequest $request)
    {
        $validated = $request->validated();

        $invoice = InvoiceRepository::store($validated);

        $data = [
            'success'       => true,
            'invoice'   => $invoice
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function show(Invoice $invoice)
    {
        $invoice?->order;
        $invoice?->order?->product;
        $invoice?->order?->user;

        $data = [
            'success' => true,
            'invoice' => $invoice
        ];

        return response()->json($data);
    }

    public function show_by_number(Request $request, string $number)
    {
        $invoice = Invoice::where('number', $number)
        ->with([
            'order',
            'order.product',
            'order.user',
            'order.products'
        ])->firstOrFail();

        $data = [
            'success' => true,
            'invoice' => $invoice
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function edit(Invoice $invoice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateInvoiceRequest $request, Invoice $invoice)
    {
        $validated = $request->validated();

        $invoice->number = $validated['number'] ?? null;
		$invoice->subject = $validated['subject'] ?? null;
		$invoice->date = $validated['date'] ?? null;
		$invoice->footer = $validated['footer'] ?? null;
		$invoice->order_id = $validated['order_id'] ?? null;

        $invoice->save();

        $data = [
            'success'       => true,
            'invoice'   => $invoice
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        $data = [
            'success' => true,
            'invoice' => $invoice
        ];

        return response()->json($data);
    }
}
