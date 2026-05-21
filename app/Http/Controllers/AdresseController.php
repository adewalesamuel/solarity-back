<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Adresse;
use App\Http\Auth;
use App\Http\Requests\StoreAdresseRequest;
use App\Http\Requests\UpdateAdresseRequest;


class AdresseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$adresses = Adresse::where('id', '>', -1)
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null || 
            $request->input('page') == '') {
            $adresses = $adresses->get();
        } else {
            $adresses = $adresses->paginate();
        }

        $data = [
            'success' => true,
            'adresses' => $adresses
        ];

        return response()->json($data);
    }
    
    public function user_index(Request $request)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
    	$adresses = Adresse::where('user_id', $auth_user->id)
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null || 
            $request->input('page') == '') {
            $adresses = $adresses->get();
        } else {
            $adresses = $adresses->paginate();
        }

        $data = [
            'success' => true,
            'adresses' => $adresses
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
    public function store(StoreAdresseRequest $request)
    {
        $validated = $request->validated();

        $adresse = new Adresse;

        $adresse->address = $validated['address'] ?? null;
		$adresse->city = $validated['city'] ?? null;
		$adresse->street = $validated['street'] ?? null;
		$adresse->postal_code = $validated['postal_code'] ?? null;
		$adresse->user_id = $validated['user_id'] ?? null;
		
        $adresse->save();

        $data = [
            'success'       => true,
            'adresse'   => $adresse
        ];
        
        return response()->json($data);
    }

    public function user_store(StoreAdresseRequest $request)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
        $validated = $request->validated();

        $adresse = new Adresse;

        $adresse->address = $validated['address'] ?? null;
		$adresse->city = $validated['city'] ?? null;
		$adresse->street = $validated['street'] ?? null;
		$adresse->postal_code = $validated['postal_code'] ?? null;
		$adresse->user_id = $validated['user_id'] ?? null;
		
        $adresse->user_id = $auth_user->id;

        $adresse->save();

        $data = [
            'success'       => true,
            'adresse'   => $adresse
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Adresse  $adresse
     * @return \Illuminate\Http\Response
     */
    public function show(Adresse $adresse)
    {
        $data = [
            'success' => true,
            'adresse' => $adresse
        ];

        return response()->json($data);
    } 

    public function user_show(Request $request, Adresse $adresse)
    {
        $auth_user = Auth::getUser($request, Auth::USER);

        $data = [
            'success' => true,
            'adresse' => Adresse::where('id', $adresse->id)
            ->where('user_id', $auth_user->id)->firstOrFail()
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Adresse  $adresse
     * @return \Illuminate\Http\Response
     */
    public function edit(Adresse $adresse)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Adresse  $adresse
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateAdresseRequest $request, Adresse $adresse)
    {
        $validated = $request->validated();

        $adresse->address = $validated['address'] ?? null;
		$adresse->city = $validated['city'] ?? null;
		$adresse->street = $validated['street'] ?? null;
		$adresse->postal_code = $validated['postal_code'] ?? null;
		$adresse->user_id = $validated['user_id'] ?? null;
		
        $adresse->save();

        $data = [
            'success'       => true,
            'adresse'   => $adresse
        ];
        
        return response()->json($data);
    }

    public function user_update(UpdateAdresseRequest $request, Adresse $adresse)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
        $validated = $request->validated();
        $adresse = Adresse::where('id', $adresse->id)
        ->where('user_id', $auth_user->id)->firstOrFail();

        $adresse->address = $validated['address'] ?? null;
		$adresse->city = $validated['city'] ?? null;
		$adresse->street = $validated['street'] ?? null;
		$adresse->postal_code = $validated['postal_code'] ?? null;
		$adresse->user_id = $validated['user_id'] ?? null;
		
        $adresse->user_id = $auth_user->id;

        $adresse->save();

        $data = [
            'success'       => true,
            'adresse'   => $adresse
        ];
        
        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Adresse  $adresse
     * @return \Illuminate\Http\Response
     */
    public function destroy(Adresse $adresse)
    {   
        $adresse->delete();

        $data = [
            'success' => true,
            'adresse' => $adresse
        ];

        return response()->json($data);
    }

    public function user_destroy(Request $request, Adresse $adresse)
    {      
        $auth_user =  Auth::getUser($request, Auth::USER);
        $adresse = Adresse::where('id', $adresse->id)
        ->where('user_id', $auth_user->id)->firstOrFail();

        $adresse->delete();

        $data = [
            'success' => true,
            'adresse' => $adresse
        ];

        return response()->json($data);
    }
}