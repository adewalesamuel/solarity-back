<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Gift;
use App\Http\Auth;
use App\Http\Requests\StoreGiftRequest;
use App\Http\Requests\UpdateGiftRequest;


class GiftController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$gifts = Gift::where('id', '>', -1)
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $gifts = $gifts->get();
        } else {
            $gifts = $gifts->paginate();
        }

        $data = [
            'success' => true,
            'gifts' => $gifts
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
    public function store(StoreGiftRequest $request)
    {
        $validated = $request->validated();

        $gift = new Gift;

        $gift->img_url = $validated['img_url'] ?? null;
		$gift->name = $validated['name'] ?? null;
		$gift->description = $validated['description'] ?? null;
		$gift->discount_amount = $validated['discount_amount'] ?? null;
		$gift->num_points = $validated['num_points'] ?? null;

        $gift->save();

        $data = [
            'success'       => true,
            'gift'   => $gift
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Gift  $gift
     * @return \Illuminate\Http\Response
     */
    public function show(Gift $gift)
    {
        $data = [
            'success' => true,
            'gift' => $gift
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Gift  $gift
     * @return \Illuminate\Http\Response
     */
    public function edit(Gift $gift)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Gift  $gift
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateGiftRequest $request, Gift $gift)
    {
        $validated = $request->validated();

        $gift->img_url = $validated['img_url'] ?? null;
		$gift->name = $validated['name'] ?? null;
		$gift->description = $validated['description'] ?? null;
		$gift->discount_amount = $validated['discount_amount'] ?? null;
		$gift->num_points = $validated['num_points'] ?? null;

        $gift->save();

        $data = [
            'success'       => true,
            'gift'   => $gift
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Gift  $gift
     * @return \Illuminate\Http\Response
     */
    public function destroy(Gift $gift)
    {
        $gift->delete();

        $data = [
            'success' => true,
            'gift' => $gift
        ];

        return response()->json($data);
    }
}
