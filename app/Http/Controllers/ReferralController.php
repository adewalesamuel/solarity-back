<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Referral;
use App\Http\Auth;
use App\Http\Requests\StoreReferralRequest;
use App\Http\Requests\UpdateReferralRequest;
use App\Models\Param;
use App\Solarity\Gift;

class ReferralController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$referrals = Referral::with(['user', 'client'])
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null ||
        $request->input('page') == '') {
            $referrals = $referrals->get();
        } else {
            $referrals = $referrals->paginate();
        }

        $data = [
            'success' => true,
            'referrals' => $referrals,
        ];

        return response()->json($data);
    }

    public function user_index(Request $request)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
    	$referrals = Referral::where('user_id', $auth_user->id)
        ->with(['user', 'client'])->orderBy('created_at', 'desc');
        $gift_point = Param::first()?->single_gift_point ?? Gift::DEFAULT_POINT;

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $referrals = $referrals->get();
        } else {
            $referrals = $referrals->paginate();
        }

        $data = [
            'success' => true,
            'referrals' => $referrals,
            'total_points' => $gift_point * Referral::count()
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
    public function store(StoreReferralRequest $request)
    {
        $validated = $request->validated();

        $referral = new Referral;

        $referral->user_id = $validated['user_id'] ?? null;
		$referral->client_id = $validated['client_id'] ?? null;

        $referral->save();

        $data = [
            'success'       => true,
            'referral'   => $referral
        ];

        return response()->json($data);
    }

    public function user_store(StoreReferralRequest $request)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
        $validated = $request->validated();

        $referral = new Referral;

        $referral->user_id = $validated['user_id'] ?? null;
		$referral->client_id = $validated['client_id'] ?? null;

        $referral->user_id = $auth_user->id;

        $referral->save();

        $data = [
            'success'       => true,
            'referral'   => $referral
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Referral  $referral
     * @return \Illuminate\Http\Response
     */
    public function show(Referral $referral)
    {
        $data = [
            'success' => true,
            'referral' => $referral
        ];

        return response()->json($data);
    }

    public function user_show(Request $request, Referral $referral)
    {
        $auth_user = Auth::getUser($request, Auth::USER);

        $data = [
            'success' => true,
            'referral' => Referral::where('id', $referral->id)
            ->where('user_id', $auth_user->id)->firstOrFail()
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Referral  $referral
     * @return \Illuminate\Http\Response
     */
    public function edit(Referral $referral)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Referral  $referral
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateReferralRequest $request, Referral $referral)
    {
        $validated = $request->validated();

        $referral->user_id = $validated['user_id'] ?? null;
		$referral->client_id = $validated['client_id'] ?? null;

        $referral->save();

        $data = [
            'success'       => true,
            'referral'   => $referral
        ];

        return response()->json($data);
    }

    public function user_update(UpdateReferralRequest $request, Referral $referral)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
        $validated = $request->validated();
        $referral = Referral::where('id', $referral->id)
        ->where('user_id', $auth_user->id)->firstOrFail();

        $referral->user_id = $validated['user_id'] ?? null;
		$referral->client_id = $validated['client_id'] ?? null;

        $referral->user_id = $auth_user->id;

        $referral->save();

        $data = [
            'success'       => true,
            'referral'   => $referral
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Referral  $referral
     * @return \Illuminate\Http\Response
     */
    public function destroy(Referral $referral)
    {
        $referral->delete();

        $data = [
            'success' => true,
            'referral' => $referral
        ];

        return response()->json($data);
    }

    public function user_destroy(Request $request, Referral $referral)
    {
        $auth_user =  Auth::getUser($request, Auth::USER);
        $referral = Referral::where('id', $referral->id)
        ->where('user_id', $auth_user->id)->firstOrFail();

        $referral->delete();

        $data = [
            'success' => true,
            'referral' => $referral
        ];

        return response()->json($data);
    }
}
