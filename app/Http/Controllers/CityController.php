<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\City;
use App\Http\Auth;
use App\Http\Requests\StoreCityRequest;
use App\Http\Requests\UpdateCityRequest;


class CityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$citys = City::where('id', '>', -1)
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $citys = $citys->get();
        } else {
            $citys = $citys->paginate();
        }

        $data = [
            'success' => true,
            'citys' => $citys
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
    public function store(StoreCityRequest $request)
    {
        $validated = $request->validated();

        $city = new City;

        $city->name = $validated['name'] ?? null;
		$city->slug = $validated['name'] ?? null;
		$city->country_id = $validated['country_id'] ?? null;

        $city->save();

        $data = [
            'success'       => true,
            'city'   => $city
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\City  $city
     * @return \Illuminate\Http\Response
     */
    public function show(City $city)
    {
        $data = [
            'success' => true,
            'city' => $city
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\City  $city
     * @return \Illuminate\Http\Response
     */
    public function edit(City $city)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\City  $city
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateCityRequest $request, City $city)
    {
        $validated = $request->validated();

        $city->name = $validated['name'] ?? null;
		$city->slug = $validated['name'] ?? null;
		$city->country_id = $validated['country_id'] ?? null;

        $city->save();

        $data = [
            'success'       => true,
            'city'   => $city
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\City  $city
     * @return \Illuminate\Http\Response
     */
    public function destroy(City $city)
    {
        $city->delete();

        $data = [
            'success' => true,
            'city' => $city
        ];

        return response()->json($data);
    }
}
