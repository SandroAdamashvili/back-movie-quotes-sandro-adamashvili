<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\ResetPasswordValidationRequest;
use App\Http\Requests\SendResetLinkRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ResetPasswordController extends Controller
{
    public function sendResetLink(SendResetLinkRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        $this->validateEmailInput($user);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::ResetLinkSent
            ? response()->json(['message' => 'Reset link sent successfully!'])
            : response()->json(['message' => __($status)], 422);
    }

    private function updateUserPassword(User $user, string $password)
    {
        if (Hash::check($password, $user->password)) {
            return response()->json(['message' => 'New password must be different from the current one.'], 422);
        }

        $user->forceFill([
            'password' => Hash::make($password),
        ])->setRememberToken(Str::random(60));

        $user->save();

        event(new PasswordReset($user));

        return null;
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                return $this->updateUserPassword($user, $password);
            }
        );

        return $status === Password::PasswordReset
            ? response()->json(['message' => 'Password reset successfull!'])
            : response()->json(['message' => __($status)], 422);
    }

    public function validateToken(ResetPasswordValidationRequest $request)
    {
        $validated = $request->validated();

        $user = User::where('email', $validated['email'])->first();

        $repo = Password::broker()->getRepository();
        $isValid = $repo->exists($user, $validated['token']);

        if (! $isValid) {
            return response()->json(['valid' => false, 'message' => 'This reset link is invalid or has expired.'], 422);
        }

        return response()->json(['valid' => true]);
    }

    private function validateEmailInput(?User $user): void
    {
        if (! $user) {
            throw ValidationException::withMessages([
                'email' => 'User with this email does not exist.',
            ]);
        }

        if (! is_null($user->google_id)) {
            throw ValidationException::withMessages([
                'email' => 'You cannot reset the password for this email.',
            ]);
        }
    }
}
