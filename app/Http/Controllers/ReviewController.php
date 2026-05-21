<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Review;
use App\Http\Auth;
use App\Http\Requests\StoreReviewRequest;
use App\Http\Requests\UpdateReviewRequest;


class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$reviews = Review::where('id', '>', -1)
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null || 
            $request->input('page') == '') {
            $reviews = $reviews->get();
        } else {
            $reviews = $reviews->paginate();
        }

        $data = [
            'success' => true,
            'reviews' => $reviews
        ];

        return response()->json($data);
    }
    
    public function user_index(Request $request)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
    	$reviews = Review::where('user_id', $auth_user->id)
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null || 
            $request->input('page') == '') {
            $reviews = $reviews->get();
        } else {
            $reviews = $reviews->paginate();
        }

        $data = [
            'success' => true,
            'reviews' => $reviews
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
    public function store(StoreReviewRequest $request)
    {
        $validated = $request->validated();

        $review = new Review;

        $review->title = $validated['title'] ?? null;
		$review->content = $validated['content'] ?? null;
		$review->score = $validated['score'] ?? null;
		$review->user_id = $validated['user_id'] ?? null;
		$review->product_id = $validated['product_id'] ?? null;
		
        $review->save();

        $data = [
            'success'       => true,
            'review'   => $review
        ];
        
        return response()->json($data);
    }

    public function user_store(StoreReviewRequest $request)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
        $validated = $request->validated();

        $review = new Review;

        $review->title = $validated['title'] ?? null;
		$review->content = $validated['content'] ?? null;
		$review->score = $validated['score'] ?? null;
		$review->user_id = $validated['user_id'] ?? null;
		$review->product_id = $validated['product_id'] ?? null;
		
        $review->user_id = $auth_user->id;

        $review->save();

        $data = [
            'success'       => true,
            'review'   => $review
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function show(Review $review)
    {
        $data = [
            'success' => true,
            'review' => $review
        ];

        return response()->json($data);
    } 

    public function user_show(Request $request, Review $review)
    {
        $auth_user = Auth::getUser($request, Auth::USER);

        $data = [
            'success' => true,
            'review' => Review::where('id', $review->id)
            ->where('user_id', $auth_user->id)->firstOrFail()
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function edit(Review $review)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateReviewRequest $request, Review $review)
    {
        $validated = $request->validated();

        $review->title = $validated['title'] ?? null;
		$review->content = $validated['content'] ?? null;
		$review->score = $validated['score'] ?? null;
		$review->user_id = $validated['user_id'] ?? null;
		$review->product_id = $validated['product_id'] ?? null;
		
        $review->save();

        $data = [
            'success'       => true,
            'review'   => $review
        ];
        
        return response()->json($data);
    }

    public function user_update(UpdateReviewRequest $request, Review $review)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
        $validated = $request->validated();
        $review = Review::where('id', $review->id)
        ->where('user_id', $auth_user->id)->firstOrFail();

        $review->title = $validated['title'] ?? null;
		$review->content = $validated['content'] ?? null;
		$review->score = $validated['score'] ?? null;
		$review->user_id = $validated['user_id'] ?? null;
		$review->product_id = $validated['product_id'] ?? null;
		
        $review->user_id = $auth_user->id;

        $review->save();

        $data = [
            'success'       => true,
            'review'   => $review
        ];
        
        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function destroy(Review $review)
    {   
        $review->delete();

        $data = [
            'success' => true,
            'review' => $review
        ];

        return response()->json($data);
    }

    public function user_destroy(Request $request, Review $review)
    {      
        $auth_user =  Auth::getUser($request, Auth::USER);
        $review = Review::where('id', $review->id)
        ->where('user_id', $auth_user->id)->firstOrFail();

        $review->delete();

        $data = [
            'success' => true,
            'review' => $review
        ];

        return response()->json($data);
    }
}