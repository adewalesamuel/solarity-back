<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\ProductCategory;
use App\Http\Auth;
use App\Http\Requests\StoreProductCategoryRequest;
use App\Http\Requests\UpdateProductCategoryRequest;


class ProductCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$product_categorys = ProductCategory::with(['product_category'])
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $product_categorys = $product_categorys->get();
        } else {
            $product_categorys = $product_categorys->paginate();
        }

        $data = [
            'success' => true,
            'product_categorys' => $product_categorys
        ];

        return response()->json($data);
    }

    public function prodcut_category_index(Request $request, ProductCategory $product_category) {
        $data = [
            'succss' => true,
            'product_categorys' => $product_category->product_categorys()
            ->orderBy('created_at', 'desc')->get()
        ];

        return response()->json($data);
    }

    public function product_index(Request $request, ProductCategory $product_category) {
        $data = [
            'success' => true,
            'products' => $product_category->products()->with(['prodcut_category'])
            ->orderby('created_at', 'desc')->paginate()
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
    public function store(StoreProductCategoryRequest $request)
    {
        $validated = $request->validated();

        $product_category = new ProductCategory;

        $product_category->display_img_url = $validated['display_img_url'] ?? null;
		$product_category->logo_img_url = $validated['logo_img_url'] ?? null;
		$product_category->name = $validated['name'] ?? null;
		$product_category->description = $validated['description'] ?? null;
		$product_category->slug = $validated['name'] ?? null;
		$product_category->product_category_id = $validated['product_category_id'] ?? null;

        $product_category->save();

        $data = [
            'success'       => true,
            'product_category'   => $product_category
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ProductCategory  $product_category
     * @return \Illuminate\Http\Response
     */
    public function show(ProductCategory $product_category)
    {
        $data = [
            'success' => true,
            'product_category' => $product_category
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ProductCategory  $product_category
     * @return \Illuminate\Http\Response
     */
    public function edit(ProductCategory $product_category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ProductCategory  $product_category
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateProductCategoryRequest $request, ProductCategory $product_category)
    {
        $validated = $request->validated();

        $product_category->display_img_url = $validated['display_img_url'] ?? null;
		$product_category->logo_img_url = $validated['logo_img_url'] ?? null;
		$product_category->name = $validated['name'] ?? null;
		$product_category->description = $validated['description'] ?? null;
		$product_category->slug = $validated['name'] ?? null;
		$product_category->product_category_id = $validated['product_category_id'] ?? null;

        $product_category->save();

        $data = [
            'success'       => true,
            'product_category'   => $product_category
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ProductCategory  $product_category
     * @return \Illuminate\Http\Response
     */
    public function destroy(ProductCategory $product_category)
    {
        $product_category->delete();

        $data = [
            'success' => true,
            'product_category' => $product_category
        ];

        return response()->json($data);
    }
}
