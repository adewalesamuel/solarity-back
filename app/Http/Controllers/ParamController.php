<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Param;
use App\Http\Auth;
use App\Http\Requests\StoreParamRequest;
use App\Http\Requests\UpdateParamRequest;


class ParamController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$params = Param::where('id', '>', -1)
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null || 
            $request->input('page') == '') {
            $params = $params->get();
        } else {
            $params = $params->paginate();
        }

        $data = [
            'success' => true,
            'params' => $params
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
    public function store(StoreParamRequest $request)
    {
        $validated = $request->validated();

        $param = new Param;

        $param->site_name = $validated['site_name'] ?? null;
		$param->site_logo = $validated['site_logo'] ?? null;
		$param->site_slogan = $validated['site_slogan'] ?? null;
		$param->primary_color = $validated['primary_color'] ?? null;
		$param->secondary_color = $validated['secondary_color'] ?? null;
		$param->default_color = $validated['default_color'] ?? null;
		$param->accent_color = $validated['accent_color'] ?? null;
		$param->font_family = $validated['font_family'] ?? null;
		$param->product_tax = $validated['product_tax'] ?? null;
		$param->copy_text = $validated['copy_text'] ?? null;
		$param->max_gift_point = $validated['max_gift_point'] ?? null;
		$param->single_gift_point = $validated['single_gift_point'] ?? null;
		$param->state = $validated['state'] ?? 'up';
		
        $param->save();

        $data = [
            'success'       => true,
            'param'   => $param
        ];
        
        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Param  $param
     * @return \Illuminate\Http\Response
     */
    public function show(Param $param)
    {
        $data = [
            'success' => true,
            'param' => $param
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Param  $param
     * @return \Illuminate\Http\Response
     */
    public function edit(Param $param)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Param  $param
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateParamRequest $request, Param $param)
    {
        $validated = $request->validated();

        $param->site_name = $validated['site_name'] ?? null;
		$param->site_logo = $validated['site_logo'] ?? null;
		$param->site_slogan = $validated['site_slogan'] ?? null;
		$param->primary_color = $validated['primary_color'] ?? null;
		$param->secondary_color = $validated['secondary_color'] ?? null;
		$param->default_color = $validated['default_color'] ?? null;
		$param->accent_color = $validated['accent_color'] ?? null;
		$param->font_family = $validated['font_family'] ?? null;
		$param->product_tax = $validated['product_tax'] ?? null;
		$param->copy_text = $validated['copy_text'] ?? null;
		$param->max_gift_point = $validated['max_gift_point'] ?? null;
		$param->single_gift_point = $validated['single_gift_point'] ?? null;
		$param->state = $validated['state'] ?? 'up';
		
        $param->save();

        $data = [
            'success'       => true,
            'param'   => $param
        ];
        
        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Param  $param
     * @return \Illuminate\Http\Response
     */
    public function destroy(Param $param)
    {   
        $param->delete();

        $data = [
            'success' => true,
            'param' => $param
        ];

        return response()->json($data);
    }
}