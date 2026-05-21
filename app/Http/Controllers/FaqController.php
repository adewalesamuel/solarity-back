<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Faq;
use App\Http\Auth;
use App\Http\Requests\StoreFaqRequest;
use App\Http\Requests\UpdateFaqRequest;
use App\Models\FaqCategory;

class FaqController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$faqs = Faq::with('faq_category')
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $faqs = $faqs->get();
        } else {
            $faqs = $faqs->paginate();
        }

        $data = [
            'success' => true,
            'faqs' => $faqs
        ];

        return response()->json($data);
    }

    public function category_slug_index(Request $request, string $slug) {
        $faq_category = FaqCategory::where('slug', $slug)->first();
        $faqs = Faq::where('faq_category_id', $faq_category->id)->paginate();

        $data = [
            'success' => true,
            'faqs' => $faqs
        ];

        return response()->json($data, 200);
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
    public function store(StoreFaqRequest $request)
    {
        $validated = $request->validated();

        $faq = new Faq;

        $faq->title = $validated['title'] ?? null;
		$faq->content = $validated['content'] ?? null;
		$faq->faq_category_id = $validated['faq_category_id'] ?? null;

        $faq->save();

        $data = [
            'success'       => true,
            'faq'   => $faq
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Faq  $faq
     * @return \Illuminate\Http\Response
     */
    public function show(Faq $faq)
    {
        $data = [
            'success' => true,
            'faq' => $faq
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Faq  $faq
     * @return \Illuminate\Http\Response
     */
    public function edit(Faq $faq)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Faq  $faq
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateFaqRequest $request, Faq $faq)
    {
        $validated = $request->validated();

        $faq->title = $validated['title'] ?? null;
		$faq->content = $validated['content'] ?? null;
		$faq->faq_category_id = $validated['faq_category_id'] ?? null;

        $faq->save();

        $data = [
            'success'       => true,
            'faq'   => $faq
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Faq  $faq
     * @return \Illuminate\Http\Response
     */
    public function destroy(Faq $faq)
    {
        $faq->delete();

        $data = [
            'success' => true,
            'faq' => $faq
        ];

        return response()->json($data);
    }
}
