<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\User;
use App\Http\Auth;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$users = User::where('id', '>', -1)
        ->orderBy('created_at', 'desc');
        $email = $request->input('email');

        if (isset($email))
            $users = $users->where('email', 'like', "%$email%");

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $users = $users->get();
        } else {
            $users = $users->paginate();
        }

        $data = [
            'success' => true,
            'users' => $users
        ];

        return response()->json($data);
    }

    public function notification_index(Request $request) {
        $auth_user = Auth::getUser($request, Auth::USER);

        $data = [
            'success' => true,
            'notifications' => $auth_user->notifications()->paginate()
        ];

        return response()->json($data, 200);
    }

    public function notification_read(Request $request, string $uuid) {
        $auth_user = Auth::getUser($request, Auth::USER);
        $auth_user->notifications()->findOrFail($uuid)->markAsRead();

        $data = ['success' => true];

        return response()->json($data, 200);
    }

    public function notificaiton_read_all(Request $request) {
        $auth_user = Auth::getUser($request, Auth::USER);
        $auth_user->notifications->markAsRead();

        $data = ['success' => true];

        return response()->json($data, 200);
    }

    /**,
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
    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();

        $user = new User;

        $user->profile_img_url = $validated['profile_img_url'] ?? null;
		$user->name = $validated['name'] ?? null;
		$user->phone_number = $validated['phone_number'] ?? null;
		$user->email = $validated['email'] ?? null;
		$user->address = $validated['address'] ?? null;
		$user->street = $validated['street'] ?? null;
		$user->postal_code = $validated['postal_code'] ?? null;
		$user->city = $validated['city'] ?? null;
        $user->referral_code = "CP" . strtoupper(Str::random(5));
		$user->type = $validated['type'] ?? 'particulier';
		$user->is_active = $validated['is_active'] ?? true;
		$user->can_receive_mail = $validated['can_receive_mail'] ?? true;
		$user->city_id = $validated['city_id'] ?? null;
        $user->password = $validated['password'] ?? null;
        $user->id_card_img_url = $validated['id_card_img_url'] ?? null;
        $user->proof_of_residence_doc_url = $validated['proof_of_residence_doc_url'] ?? null;

        $user->save();

        $data = [
            'success'       => true,
            'user'   => $user
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        $data = [
            'success' => true,
            'user' => $user
        ];

        return response()->json($data);
    }

    public function profile_show(Request $request)
    {
        $data = [
            'success' => true,
            'user' => Auth::getUser($request, Auth::USER)
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $validated = $request->validated();

        $user->profile_img_url = $validated['profile_img_url'] ?? null;
		$user->name = $validated['name'] ?? null;
		$user->phone_number = $validated['phone_number'] ?? null;
		$user->email = $validated['email'] ?? null;
		$user->address = $validated['address'] ?? null;
		$user->street = $validated['street'] ?? null;
		$user->postal_code = $validated['postal_code'] ?? null;
		$user->city = $validated['city'] ?? null;
		$user->referral_code = $validated['referral_code'] ?? null;
		$user->type = $validated['type'] ?? 'particulier';
		$user->is_active = $validated['is_active'] ?? true;
		$user->can_receive_mail = $validated['can_receive_mail'] ?? true;
		$user->city_id = $validated['city_id'] ?? null;
		$user->id_card_img_url = $validated['id_card_img_url'] ?? null;
        $user->proof_of_residence_doc_url = $validated['proof_of_residence_doc_url'] ?? null;


        if ($validated['password' ])
            $user->password = $validated['password'] ?? null;

        $user->save();

        $data = [
            'success'       => true,
            'user'   => $user
        ];

        return response()->json($data);
    }

    public function profile_update(UpdateUserRequest $request)
    {
        $user = Auth::getUser($request, Auth::USER);
        $validated = $request->validated();

        $user->profile_img_url = $validated['profile_img_url'] ?? null;
		$user->name = $validated['name'] ?? null;
		$user->phone_number = $validated['phone_number'] ?? null;
		$user->email = $validated['email'] ?? null;
		$user->address = $validated['address'] ?? null;
		$user->street = $validated['street'] ?? null;
		$user->postal_code = $validated['postal_code'] ?? null;
		$user->city = $validated['city'] ?? null;
		$user->referral_code = $validated['referral_code'] ?? null;
		$user->type = $validated['type'] ?? 'particulier';
		$user->is_active = $validated['is_active'] ?? true;
		$user->can_receive_mail = $validated['can_receive_mail'] ?? true;
		$user->city_id = $validated['city_id'] ?? null;
        $user->id_card_img_url = $validated['id_card_img_url'] ?? null;
        $user->proof_of_residence_doc_url = $validated['proof_of_residence_doc_url'] ?? null;

        if ($validated['password' ])
            $user->password = $validated['password'] ?? null;

        $user->save();

        $data = [
            'success'       => true,
            'user'   => $user
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        $user->delete();

        $data = [
            'success' => true,
            'user' => $user
        ];

        return response()->json($data);
    }
}
