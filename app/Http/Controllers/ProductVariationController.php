<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductVariation;
use App\Http\Requests\StoreProductVariationRequest;
use App\Http\Requests\UpdateProductVariationRequest;


class ProductVariationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$product_variations = ProductVariation::where('id', '>', -1)
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $product_variations = $product_variations->get();
        } else {
            $product_variations = $product_variations->paginate();
        }

        $data = [
            'success' => true,
            'product_variations' => $product_variations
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
    public function store(StoreProductVariationRequest $request)
    {
        $validated = $request->validated();

        $product_variation = new ProductVariation;

        $product_variation->product_id = $validated['product_id'] ?? null;
		$product_variation->variation_id = $validated['variation_id'] ?? null;
		$product_variation->value = $validated['value'] ?? null;
		$product_variation->details = $validated['details'] ?? null;
		$product_variation->unit_price = $validated['unit_price'] ?? 0;

        $product_variation->save();

        $data = [
            'success'       => true,
            'product_variation'   => $product_variation
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ProductVariation  $product_variation
     * @return \Illuminate\Http\Response
     */
    public function show(ProductVariation $product_variation)
    {
        $data = [
            'success' => true,
            'product_variation' => $product_variation
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ProductVariation  $product_variation
     * @return \Illuminate\Http\Response
     */
    public function edit(ProductVariation $product_variation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ProductVariation  $product_variation
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateProductVariationRequest $request, ProductVariation $product_variation)
    {
        $validated = $request->validated();

        $product_variation->product_id = $validated['product_id'] ?? null;
		$product_variation->variation_id = $validated['variation_id'] ?? null;
		$product_variation->value = $validated['value'] ?? null;
		$product_variation->details = $validated['details'] ?? null;
		$product_variation->unit_price = $validated['unit_price'] ?? 0;

        $product_variation->save();

        $data = [
            'success'       => true,
            'product_variation'   => $product_variation
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ProductVariation  $product_variation
     * @return \Illuminate\Http\Response
     */
    public function destroy(ProductVariation $product_variation)
    {
        $product_variation->delete();

        $data = [
            'success' => true,
            'product_variation' => $product_variation
        ];

        return response()->json($data);
    }
}
