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

        $redirect = $this->checkEmailConflict($googleUser->getEmail());
        if ($redirect) {
            return $redirect;
        }

        $user = $this->createOrUpdateUser($googleUser);

        Auth::login($user);

        return redirect(config('app.frontend_url') . '/dashboard');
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

    private function checkEmailConflict(string $email)
    {
        $existingUser = User::where('email', $email)->first();

        if ($existingUser) {
            if (is_null($existingUser->google_id) && ! is_null($existingUser->password)) {
                return redirect(config('app.frontend_url') . '/?error=email_exists');
            }
        }

        return null;
    }
}
