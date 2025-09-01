<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    public function login(LoginRequest $request)
    {
        $loginInput = $request->input('email');
        $password = $request->input('password');
        $remember = $request->boolean('remember');

        $loginField = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        if (! Auth::attempt([$loginField => $loginInput, 'password' => $password], $remember)) {
            throw ValidationException::withMessages([
                'email' => "user with these credentials doesn't exist.",
            ]);
        }

        $request->session()->regenerate();

        return response()->json([
            'message' => 'Logged in successfully.',
            'user'    => Auth::user(),
        ]);
    }

    public function logout(Request $request)
    {
        auth('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
