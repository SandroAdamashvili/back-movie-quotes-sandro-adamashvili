<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Contracts\User as GoogleUser;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        $redirectUrl = Socialite::driver('google')->stateless()->redirect()->getTargetUrl();

        return response()->json([
            'url' => $redirectUrl,
        ]);
    }

    public function callback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

        if ($this->checkEmailConflict($googleUser->getEmail())) {
            return response()->json([
                'message' => 'User with this email already exists',
            ], 409);
        }

        $user = $this->createOrUpdateUser($googleUser);

        Auth::login($user);

        return response()->json([
            'message' => 'Login successful',
            'user'    => $user,
        ]);
    }

    private function createOrUpdateUser(GoogleUser $googleUser): User
    {
        return User::updateOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name'              => $googleUser->getName(),
                'google_id'         => $googleUser->getId(),
                'email_verified_at' => now(),
                'password'          => null,
                'avatar'            => $googleUser->getAvatar(),
            ]
        );
    }

    private function checkEmailConflict(string $email): bool
    {
        $existingUser = User::where('email', $email)->first();

        return $existingUser && is_null($existingUser->google_id) && ! is_null($existingUser->password);
    }
}
