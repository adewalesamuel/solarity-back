<?php

namespace App\Http;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Admin;


class Auth {
    public const ADMIN = "admin";
    public const USER = "user";

    public static function getUser(Request $request, string $type='user')
    {
        return $request->user();
    }

    private static function getAdminByToken(string $token)
    {
        return Admin::where('api_token', $token)->first();
    }

    private static function getUserByToken($token)
    {
        return User::where('api_token', $token)->first();

    }
}
