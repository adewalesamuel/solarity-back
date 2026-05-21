<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\FaqCategory;
use App\Http\Auth;
use App\Http\Requests\StoreFaqCategoryRequest;
use App\Http\Requests\UpdateFaqCategoryRequest;


class FaqCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$faq_categorys = FaqCategory::where('id', '>', -1)
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $faq_categorys = $faq_categorys->get();
        } else {
            $faq_categorys = $faq_categorys->paginate();
        }

        $data = [
            'success' => true,
            'faq_categorys' => $faq_categorys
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
    public function store(StoreFaqCategoryRequest $request)
    {
        $validated = $request->validated();

        $faq_category = new FaqCategory;

        $faq_category->name = $validated['name'] ?? null;
		$faq_category->slug = $validated['name'] ?? null;
		$faq_category->decription = $validated['decription'] ?? null;

        $faq_category->save();

        $data = [
            'success'       => true,
            'faq_category'   => $faq_category
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\FaqCategory  $faq_category
     * @return \Illuminate\Http\Response
     */
    public function show(FaqCategory $faq_category)
    {
        $data = [
            'success' => true,
            'faq_category' => $faq_category
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\FaqCategory  $faq_category
     * @return \Illuminate\Http\Response
     */
    public function edit(FaqCategory $faq_category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\FaqCategory  $faq_category
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateFaqCategoryRequest $request, FaqCategory $faq_category)
    {
        $validated = $request->validated();

        $faq_category->name = $validated['name'] ?? null;
		$faq_category->slug = $validated['slug'] ?? $validated['name'];
		$faq_category->decription = $validated['decription'] ?? null;

        $faq_category->save();

        $data = [
            'success'       => true,
            'faq_category'   => $faq_category
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\FaqCategory  $faq_category
     * @return \Illuminate\Http\Response
     */
    public function destroy(FaqCategory $faq_category)
    {
        $faq_category->delete();

        $data = [
            'success' => true,
            'faq_category' => $faq_category
        ];

        return response()->json($data);
    }
}
