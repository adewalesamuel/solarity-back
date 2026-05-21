<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiAdminAuthController extends Controller
{
    const GUARD = 'admin';

    public function login(Request $request) {
        $credentials = $request->only("email", "password");

        if (!Auth::guard(self::GUARD)->attempt($credentials)) {
            $data = [
                'error' => true,
                'message' => "Mail ou mot de passe incorrect"
            ];

            return response()->json($data, 404);
        }

        $user = $request->user(self::GUARD);

        $data = [
            "success" => true,
            "admin" => $user,
            "token" => $user->createToken(
                'admin_token',
                ['admin-access'])->plainTextToken
        ];

        return response()->json($data);

    }

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();

        $data = [
            "success" => true,
        ];

        return response()->json($data, 200);
    }

}
