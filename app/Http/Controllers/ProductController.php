<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Estimate;
use App\Models\ProductCategory;
use App\Solarity\ProductCategoryType;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $limit = $request->input('limit');
        $category = $request->input('category');
        $type = $request->input('type');

    	$products = Product::with(['product_category'])
        ->orderBy('created_at', 'desc');

        if (isset($category)) {
            $product_category = ProductCategory::where('slug', $category)->firstOrFail();
            $products = $products->where('product_category_id', $product_category->id);
        }

        if (isset($type)) $products = $products->where('type', $type);

        if (isset($limit) && intval($limit) < 10)
            $products  = $products->limit($limit);

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $products = $products->get();
        } else {
            $products = $products->paginate();
        }

        $data = [
            'success' => true,
            'products' => $products
        ];

        return response()->json($data);
    }

    public function estimate_index(Request $request, Estimate $estimate) {
        $products = [];

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $products = $estimate->products()->get();
        } else {
            $products = $estimate->products()->paginate();
        }

        $data = [
            'success' => true,
            'products' => $products,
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
    public function store(StoreProductRequest $request)
    {
        $validated = $request->validated();

        $product = new Product;

        $product->img_url = $validated['img_url'] ?? null;
		$product->img_url_list = $validated['img_url_list'] ?? null;
		$product->name = $validated['name'] ?? null;
		$product->slug = $validated['name'] ?? null;
		$product->type = $validated['type'] ?? 'product';
		$product->primary_price = $validated['primary_price'] ?? null;
		$product->other_price = $validated['other_price'] ?? null;
		$product->full_price = $validated['full_price'] ?? null;
		$product->first_deposit_amount = $validated['full_price'] ?? null;
		$product->discount_amount = $validated['discount_amount'] ?? null;
		$product->discount_end_date = $validated['discount_end_date'] ?? null;
		$product->primary_period = $validated['primary_period'] ?? null;
		$product->other_period = $validated['other_period'] ?? null;
		$product->full_period = $validated['full_period'] ?? null;
		$product->details = $validated['details'] ?? null;
		$product->description = $validated['description'] ?? null;
		$product->excerpt = $validated['excerpt'] ?? null;
		$product->feature_list = $validated['feature_list'] ?? null;
		$product->amount_in_stock = $validated['amount_in_stock'] ?? 1;
		$product->characteristic_list = $validated['characteristic_list'] ?? null;
		$product->has_documents = $validated['has_documents'] ?? false;
		$product->technical_doc_url = $validated['technical_doc_url'] ?? null;
		$product->product_category_id = $validated['product_category_id'] ?? null;

        $product->save();

        $data = [
            'success'       => true,
            'product'   => $product
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function show(Product $product)
    {
        $data = [
            'success' => true,
            'product' => $product
        ];

        return response()->json($data);
    }

    public function lastest_batterie() {
        $batterie_category = ProductCategory::where(
            'slug', ProductCategoryType::BATTERIE)->firstOrFail();
        $product = Product::where('product_category_id', $batterie_category->id)
        ->latest()->first();

        $data = [
            'success' => true,
            'product' => $product
        ];

        return response()->json($data, 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function show_by_slug(string $slug)
    {
        $data = [
            'success' => true,
            'product' => Product::where('slug', $slug)->firstOrFail()
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        $validated = $request->validated();

        $product->img_url = $validated['img_url'] ?? null;
		$product->img_url_list = $validated['img_url_list'] ?? null;
		$product->name = $validated['name'] ?? null;
		$product->slug = $validated['slug'] ?? null;
		$product->type = $validated['type'] ?? 'product';
		$product->primary_price = $validated['primary_price'] ?? null;
		$product->other_price = $validated['other_price'] ?? null;
		$product->full_price = $validated['full_price'] ?? null;
		$product->first_deposit_amount = $validated['first_deposit_amount'] ?? null;
		$product->discount_amount = $validated['discount_amount'] ?? null;
		$product->discount_end_date = $validated['discount_end_date'] ?? null;
		$product->primary_period = $validated['primary_period'] ?? null;
		$product->other_period = $validated['other_period'] ?? null;
		$product->full_period = $validated['full_period'] ?? null;
		$product->details = $validated['details'] ?? null;
		$product->description = $validated['description'] ?? null;
		$product->excerpt = $validated['excerpt'] ?? null;
		$product->feature_list = $validated['feature_list'] ?? null;
		$product->amount_in_stock = $validated['amount_in_stock'] ?? 1;
		$product->characteristic_list = $validated['characteristic_list'] ?? null;
		$product->has_documents = $validated['has_documents'] ?? false;
		$product->technical_doc_url = $validated['technical_doc_url'] ?? null;
		$product->product_category_id = $validated['product_category_id'] ?? null;

        $product->save();

        $data = [
            'success'       => true,
            'product'   => $product
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function destroy(Product $product)
    {
        $product->delete();

        $data = [
            'success' => true,
            'product' => $product
        ];

        return response()->json($data);
    }
}
