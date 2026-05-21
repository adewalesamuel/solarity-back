<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EstimateProduct;
use App\Http\Requests\StoreEstimateProductRequest;
use App\Http\Requests\UpdateEstimateProductRequest;
use App\Models\Estimate;
use App\Models\Product;

class EstimateProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$estimate_products = EstimateProduct::where('id', '>', -1)
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $estimate_products = $estimate_products->get();
        } else {
            $estimate_products = $estimate_products->paginate();
        }

        $data = [
            'success' => true,
            'estimate_products' => $estimate_products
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
    public function store(StoreEstimateProductRequest $request)
    {
        $validated = $request->validated();

        $estimate_product = new EstimateProduct;

        $estimate_product->product_id = $validated['product_id'] ?? null;
		$estimate_product->estimate_id = $validated['estimate_id'] ?? null;
		$estimate_product->quantity = $validated['quantity'] ?? 1;

        $estimate_product->save();

        $data = [
            'success'       => true,
            'estimate_product'   => $estimate_product
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\EstimateProduct  $estimate_product
     * @return \Illuminate\Http\Response
     */
    public function show(Estimate $estimate, Product $product)
    {
        $estimate_product = EstimateProduct::where(
            'estimate_id', $estimate->id)
            ->where('product_id', $product->id)
            ->firstOrFail();

        $data = [
            'success' => true,
            'estimate_product' => $estimate_product
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\EstimateProduct  $estimate_product
     * @return \Illuminate\Http\Response
     */
    public function edit(EstimateProduct $estimate_product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\EstimateProduct  $estimate_product
     * @return \Illuminate\Http\Response
     */
    public function update(
        UpdateEstimateProductRequest $request,
        Estimate $estimate,
        Product $product
        )
    {
        $validated = $request->validated();
        $estimate_product = EstimateProduct::where(
            'estimate_id', $estimate->id)
        ->where('product_id', $product->id)
        ->firstOrFail();

        $estimate_product->product_id = $validated['product_id'] ?? null;
		$estimate_product->estimate_id = $validated['estimate_id'] ?? null;
		$estimate_product->quantity = $validated['quantity'] ?? 1;

        $estimate_product->save();

        $data = [
            'success'       => true,
            'estimate_product'   => $estimate_product
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\EstimateProduct  $estimate_product
     * @return \Illuminate\Http\Response
     */
    public function destroy(Estimate $estimate, Product $product)
    {
        $estimate->products()->detach($product->id);

        $data = ['success' => true];

        return response()->json($data);
    }
}
