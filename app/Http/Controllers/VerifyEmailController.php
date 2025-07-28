<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

class VerifyEmailController extends Controller
{
    public function verify(EmailVerificationRequest $request)
    {
        $user = $request->user();

        if ($response = $this->checkIfAlreadyVerified($user)) {
            return $response;
        }

        $request->fulfill();

        return response()->json(['message' => 'Email verified successfully.']);
    }

    public function resend(Request $request)
    {
        $user = $request->user();

        if ($response = $this->checkIfAlreadyVerified($user)) {
            return $response;
        }

        $user->sendEmailVerificationNotification();

        return response()->json(['message' => 'Verification link sent.']);
    }

    private function checkIfAlreadyVerified($user)
    {
        if ($user->hasVerifiedEmail()) {
            return response()->json(['message' => 'Email already verified.'], 409);
        }

        return null;
    }
}
