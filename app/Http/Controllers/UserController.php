<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function index(Request $request)
    {
        return $request->user();
    }

    public function update(UpdateUserRequest $request)
    {
        $user = Auth::user();

        $validated = $request->validated();

        $this->updateName($user, $validated);
        $this->updatePassword($user, $validated);
        $this->updateAvatar($user, $request);

        $user->save();
    }

    private function updateName(User $user, array $validated): void
    {
        if (isset($validated['name'])) {
            $user->name = $validated['name'];
        }
    }

    private function updatePassword(User $user, array $validated): void
    {
        if (isset($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
    }

    private function updateAvatar(User $user, UpdateUserRequest $request): void
    {
        if ($request->hasFile('avatar')) {
            $user->clearMediaCollection('avatar');
            $user->addMediaFromRequest('avatar')->toMediaCollection('avatar');
            $user->avatar = $user->getFirstMediaUrl('avatar');
        }
    }
}
