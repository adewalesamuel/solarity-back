<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Article;
use App\Http\Auth;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;


class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$articles = Article::with(['blog_category', 'admin'])
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $articles = $articles->get();
        } else {
            $articles = $articles->paginate();
        }

        $data = [
            'success' => true,
            'articles' => $articles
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
    public function store(StoreArticleRequest $request)
    {
        $validated = $request->validated();

        $article = new Article;

        $article->display_img_url = $validated['display_img_url'] ?? null;
		$article->title = $validated['title'] ?? null;
		$article->slug = $validated['name'] ?? null;
		$article->excerpt = $validated['excerpt'] ?? null;
		$article->content = $validated['content'] ?? null;
		$article->time_estimate = $validated['time_estimate'] ?? null;
		$article->tag_list = $validated['tag_list'] ?? null;
		$article->blog_category_id = $validated['blog_category_id'] ?? null;
		$article->admin_id = $validated['admin_id'] ?? null;

        $article->save();

        $data = [
            'success'       => true,
            'article'   => $article
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Article  $article
     * @return \Illuminate\Http\Response
     */
    public function show(Article $article)
    {
        $data = [
            'success' => true,
            'article' => $article
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Article  $article
     * @return \Illuminate\Http\Response
     */
    public function edit(Article $article)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Article  $article
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateArticleRequest $request, Article $article)
    {
        $validated = $request->validated();

        $article->display_img_url = $validated['display_img_url'] ?? null;
		$article->title = $validated['title'] ?? null;
		$article->slug = $validated['name'] ?? null;
		$article->excerpt = $validated['excerpt'] ?? null;
		$article->content = $validated['content'] ?? null;
		$article->time_estimate = $validated['time_estimate'] ?? null;
		$article->tag_list = $validated['tag_list'] ?? null;
		$article->blog_category_id = $validated['blog_category_id'] ?? null;
		$article->admin_id = $validated['admin_id'] ?? null;

        $article->save();

        $data = [
            'success'       => true,
            'article'   => $article
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Article  $article
     * @return \Illuminate\Http\Response
     */
    public function destroy(Article $article)
    {
        $article->delete();

        $data = [
            'success' => true,
            'article' => $article
        ];

        return response()->json($data);
    }
}
