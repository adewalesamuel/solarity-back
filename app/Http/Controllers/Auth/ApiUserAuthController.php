<?php

namespace App\Http\Controllers\Auth;

use App\Brevo\Brevo;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use App\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Jobs\MailNotificationJob;
use App\Notifications\UserWelcomeNotification;

class ApiUserAuthController extends Controller
{
    public function login(Request $request) {
        $credentials = $request->only("email", "password");

        if (!Auth::guard()->attempt($credentials)) {
            $data = [
                'error' => true,
                'message' => "Mail ou mot de passe incorrect"
            ];

            return response()->json($data, 404);
        }

        $data = [
            "success" => true,
            "user" => $request->user(),
            "token" => $request->user()
            ->createToken('user_token', ['user-access'])->plainTextToken
        ];

        return response()->json($data);
    }

    public function register(StoreUserRequest $request) {
        $validated = $request->validated();

        $user = new User;

		$user->name = $validated['name'] ?? null;
		$user->phone_number = $validated['phone_number'] ?? null;
		$user->email = $validated['email'] ?? null;
		$user->address = $validated['address'] ?? null;
		$user->street = $validated['street'] ?? null;
		$user->postal_code = $validated['postal_code'] ?? null;
        $user->referral_code = "CP" . strtoupper(Str::random(5));
		$user->type = $validated['type'] ?? 'particulier';
		$user->can_receive_mail = $validated['can_receive_mail'] ?? true;
        $user->password = $validated['password'] ?? null;

        $user->save();

        MailNotificationJob::dispatchAfterResponse(
            $user,new UserWelcomeNotification()
        );

        $brevo = new Brevo();
        $brevo->createContact(
            $validated['email'],
            [
                'NOM' => $validated['name'] ?? '',
                'SMS' => $validated['phone_number'] ?? ''
            ]
        );

        $data = [
            'success'  => true,
            "user" => $user,
            "token" => $user->createToken('user_token', ['user-access'])->plainTextToken
        ];

        return response()->json($data);
    }

    public function forgot_password(ForgotPasswordRequest $request) {
        $validated = $request->validated();
        $status = Password::sendResetLink($validated);

        $data = [
            'status' => __($status)
        ];

        return response()->json($data, 200);
    }

    public function reset_password(ResetPasswordRequest $request) {
        $validated = $request->validated();

        $status = Password::reset(
            $validated,
            function (User $user, string $password) {
                $user->password = $password;
                $user->save();

                event(new PasswordReset($user));
            }
        );

        $data = [
            'status' => __($status)
        ];

        return response()->json($data, 200);
    }

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();

        $data = [
            "success" => true,
        ];

        return response()->json($data, 200);
    }

}
