<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\BlogCategory;
use App\Http\Auth;
use App\Http\Requests\StoreBlogCategoryRequest;
use App\Http\Requests\UpdateBlogCategoryRequest;
use App\Models\Article;

class BlogCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$blog_categorys = BlogCategory::with(['blog_category'])
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $blog_categorys = $blog_categorys->get();
        } else {
            $blog_categorys = $blog_categorys->paginate();
        }

        $data = [
            'success' => true,
            'blog_categorys' => $blog_categorys
        ];

        return response()->json($data);
    }

    public function blog_category_index(Request $request, BlogCategory $blog_category) {
        $data = [
            'success' => true,
            'blog_categary' => $blog_category->blog_categorys()
            ->orderBy('created_at', 'desc')->get()
        ];

        return response()->json($data);
    }

    public function article_index(Request $request, BlogCategory $blog_category) {
        $data = [
            'suceess' => true,
            'artcles' => $blog_category->articles()->with(['blog_category', 'admin'])
            ->orderBy('created_at', 'desc')->paginate()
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
    public function store(StoreBlogCategoryRequest $request)
    {
        $validated = $request->validated();

        $blog_category = new BlogCategory;

        $blog_category->display_img_url = $validated['display_img_url'] ?? null;
		$blog_category->logo_img_url = $validated['logo_img_url'] ?? null;
		$blog_category->name = $validated['name'] ?? null;
		$blog_category->description = $validated['description'] ?? null;
		$blog_category->slug = $validated['name'] ?? null;
		$blog_category->blog_category_id = $validated['blog_category_id'] ?? null;

        $blog_category->save();

        $data = [
            'success'       => true,
            'blog_category'   => $blog_category
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\BlogCategory  $blog_category
     * @return \Illuminate\Http\Response
     */
    public function show(BlogCategory $blog_category)
    {
        $data = [
            'success' => true,
            'blog_category' => $blog_category
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BlogCategory  $blog_category
     * @return \Illuminate\Http\Response
     */
    public function edit(BlogCategory $blog_category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\BlogCategory  $blog_category
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBlogCategoryRequest $request, BlogCategory $blog_category)
    {
        $validated = $request->validated();

        $blog_category->display_img_url = $validated['display_img_url'] ?? null;
		$blog_category->logo_img_url = $validated['logo_img_url'] ?? null;
		$blog_category->name = $validated['name'] ?? null;
		$blog_category->description = $validated['description'] ?? null;
		$blog_category->slug = $validated['name'] ?? null;
		$blog_category->blog_category_id = $validated['blog_category_id'] ?? null;

        $blog_category->save();

        $data = [
            'success'       => true,
            'blog_category'   => $blog_category
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BlogCategory  $blog_category
     * @return \Illuminate\Http\Response
     */
    public function destroy(BlogCategory $blog_category)
    {
        $blog_category->delete();

        $data = [
            'success' => true,
            'blog_category' => $blog_category
        ];

        return response()->json($data);
    }
}
