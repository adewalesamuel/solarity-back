<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Variation;
use App\Http\Requests\StoreVariationRequest;
use App\Http\Requests\UpdateVariationRequest;
use App\Solarity\VariationType;

class VariationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$variations = Variation::where('id', '>', -1)
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $variations = $variations->get();
        } else {
            $variations = $variations->paginate();
        }

        $data = [
            'success' => true,
            'variations' => $variations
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
    public function store(StoreVariationRequest $request)
    {
        $validated = $request->validated();

        $variation = new Variation;

        $variation->name = $validated['name'] ?? null;
		$variation->slug = $validated['name'] ?? null;
		$variation->type = $validated['type'] ?? VariationType::DEFAULT;
		$variation->description = $validated['description'] ?? null;
		$variation->icon_img_url = $validated['icon_img_url'] ?? null;
		$variation->display_img_url = $validated['display_img_url'] ?? null;

        $variation->save();

        $data = [
            'success'       => true,
            'variation'   => $variation
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Variation  $variation
     * @return \Illuminate\Http\Response
     */
    public function show(Variation $variation)
    {
        $data = [
            'success' => true,
            'variation' => $variation
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Variation  $variation
     * @return \Illuminate\Http\Response
     */
    public function edit(Variation $variation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Variation  $variation
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateVariationRequest $request, Variation $variation)
    {
        $validated = $request->validated();

        $variation->name = $validated['name'] ?? null;
		$variation->slug = $validated['slug'] ?? $variation->slug ?? '';
		$variation->type = $validated['type'] ?? VariationType::DEFAULT;
		$variation->description = $validated['description'] ?? null;
		$variation->icon_img_url = $validated['icon_img_url'] ?? null;
		$variation->display_img_url = $validated['display_img_url'] ?? null;

        $variation->save();

        $data = [
            'success'       => true,
            'variation'   => $variation
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Variation  $variation
     * @return \Illuminate\Http\Response
     */
    public function destroy(Variation $variation)
    {
        $variation->delete();

        $data = [
            'success' => true,
            'variation' => $variation
        ];

        return response()->json($data);
    }
}
